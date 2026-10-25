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

$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
if ($slug === '' || mb_strlen($slug) > 200) {
    json_response(['status' => 'error', 'message' => 'Missing or invalid slug.'], 400);
}

$cacheFile = sys_get_temp_dir() . '/raw_blog_post_' . md5($slug) . '.json';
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
    error_log('get-blog-post.php: odoo_connect failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Could not load this post.'], 500);
}

$rows = odoo_call($uid, 'rawtech.blog.post', 'search_read',
    [[ [['slug', '=', $slug], ['published', '=', true]] ]],
    ['fields' => ['id', 'name', 'excerpt', 'content', 'category', 'author', 'publish_date', 'write_date', 'video_filename'], 'limit' => 1]
);

if (!is_array($rows)) {
    error_log('get-blog-post.php: search_read failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Could not load this post.'], 500);
}

if (empty($rows)) {
    json_response(['status' => 'error', 'message' => 'Post not found.'], 404);
}

$r  = $rows[0];
$id = (int) $r['id'];

// Images/videos inserted with Odoo's editor are saved as relative paths such as
// /web/image/123, which only exist on the Odoo server. On this site they show as
// broken images, so point them at the Odoo address.
$content = (string) ($r['content'] ?? '');
if ($content !== '' && defined('ODOO_URL')) {
    $content = preg_replace('~(\s(?:src|poster)\s*=\s*["\'])/web/~i', '${1}' . rtrim(ODOO_URL, '/') . '/web/', $content);
}
$v  = substr(md5((string) ($r['write_date'] ?? '')), 0, 8);

// Only advertise a cover image if the post has one (cheap id-only query).
// Otherwise the popup showed a broken/removed cover and could not tell that the
// post had no separate media.
$hasImage = true;
$imgRows = odoo_call($uid, 'rawtech.blog.post', 'search_read',
    [[ [['id', '=', $id], ['image', '!=', false]] ]],
    ['fields' => ['id'], 'limit' => 1]
);
if (is_array($imgRows)) { $hasImage = !empty($imgRows); }

$post = [
    'id'           => $r['id'],
    'title'        => $r['name'] ?? '',
    'excerpt'      => $r['excerpt'] ?? '',
    'content'      => $content,
    'category'     => (string) ($r['category'] ?? ''),
    'author'       => (string) ($r['author'] ?? ''),
    'publish_date' => $r['publish_date'] ?? '',
    'image_url'    => $hasImage ? ('get-blog-image.php?id=' . $id . '&v=' . $v) : null,
    // video_filename is a cheap Char field, unlike 'video' itself (a base64
    // blob) - its presence tells us whether to show a video player at all.
    'video_url'    => !empty($r['video_filename']) ? ('get-blog-video.php?id=' . $id . '&v=' . $v) : null,
];

$json = json_encode(['status' => 'success', 'post' => $post]);
raw_atomic_write($cacheFile, $json);

header('Content-Type: application/json');
echo $json;
