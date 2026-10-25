<?php
require_once __DIR__ . '/config.php';

// Write to a temp file, then rename: a request that reads the cache while it is
// being written never sees a half-written (truncated) file.
if (!function_exists('raw_atomic_write')) {
    function raw_atomic_write($path, $data) {
        $tmp = $path . '.' . uniqid('', true) . '.tmp';
        if (@file_put_contents($tmp, $data) === false) { @unlink($tmp); return false; }
        if (!@rename($tmp, $path)) { @unlink($tmp); return false; }
        return true;
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['status' => 'error', 'message' => 'Invalid request method.'], 405);
}

$limit    = isset($_GET['limit'])    ? max(1, min(50, (int) $_GET['limit'])) : 9;
$offset   = isset($_GET['offset'])   ? max(0, (int) $_GET['offset'])         : 0;
$category = isset($_GET['category']) ? trim((string) $_GET['category'])     : '';

// 5-minute cache per (limit, offset, category) combo — blog listings change
// far less often than the live comment feed, so a longer cache is fine and
// keeps repeat page loads off Odoo entirely.
$cacheKey  = 'raw_blog_list_' . md5($limit . '_' . $offset . '_' . $category);
$cacheFile = sys_get_temp_dir() . '/' . $cacheKey . '.json';
if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 300) {
    $cached = @file_get_contents($cacheFile);
    if ($cached !== false && $cached !== '') {
        header('Content-Type: application/json');
        echo $cached;
        exit;
    }
}

$uid = odoo_connect();
if (!$uid) {
    error_log('get-blog-posts.php: odoo_connect failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Could not load blog posts.'], 500);
}

$domain = [['published', '=', true]];
if ($category !== '') {
    $domain[] = ['category', '=', $category];
}

// Note: we deliberately do NOT fetch the 'image' field here — it's a
// base64 blob and this call can return many rows at once. The browser
// gets a plain URL and get-blog-image.php streams the bytes on demand.
$rows = odoo_call($uid, 'rawtech.blog.post', 'search_read',
    [[$domain]],
    [
        'fields' => ['name', 'slug', 'excerpt', 'category', 'author', 'publish_date', 'write_date', 'video_filename'],
        'order'  => 'publish_date desc, id desc',
        'limit'  => $limit,
        'offset' => $offset,
    ]
);

if (!is_array($rows)) {
    error_log('get-blog-posts.php: search_read failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Could not load blog posts.'], 500);
}

// Which of these posts really have a cover image? Asking for ids only is cheap
// (no base64 blobs). Without this every post advertised an image_url, so posts
// with no image produced a 404 per card and the card could never fall back to
// its video.
$withImage  = [];
$imageKnown = false;
$ids = [];
foreach ($rows as $r) { $ids[] = (int) $r['id']; }
if ($ids) {
    $imgRows = odoo_call($uid, 'rawtech.blog.post', 'search_read',
        [[ [['id', 'in', $ids], ['image', '!=', false]] ]],
        ['fields' => ['id']]
    );
    if (is_array($imgRows)) {
        $imageKnown = true;
        foreach ($imgRows as $x) { $withImage[(int) $x['id']] = true; }
    }
}

$posts = [];
foreach ($rows as $r) {
    $id = (int) $r['id'];
    // ?v= changes whenever the post is edited, so a replaced cover image or video
    // is not hidden behind the browser's 24h cache.
    $v  = substr(md5((string) ($r['write_date'] ?? '')), 0, 8);
    $hasImage = $imageKnown ? isset($withImage[$id]) : true;   // if the check failed, behave as before
    $posts[] = [
        'id'           => $r['id'],
        'slug'         => $r['slug'] ?? '',
        'title'        => $r['name'] ?? '',
        'excerpt'      => $r['excerpt'] ?? '',
        'category'     => (string) ($r['category'] ?? ''),
        'author'       => (string) ($r['author'] ?? ''),
        'publish_date' => $r['publish_date'] ?? '',
        'image_url'    => $hasImage ? ('get-blog-image.php?id=' . $id . '&v=' . $v) : null,
        // video_filename is a cheap Char field; lets the card show a video tile
        'video_url'    => !empty($r['video_filename']) ? ('get-blog-video.php?id=' . $id . '&v=' . $v) : null,
    ];
}

$json = json_encode(['status' => 'success', 'posts' => $posts]);
raw_atomic_write($cacheFile, $json);

header('Content-Type: application/json');
echo $json;
