<?php
require_once __DIR__ . '/config.php';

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
        'fields' => ['name', 'slug', 'excerpt', 'category', 'author', 'publish_date'],
        'order'  => 'publish_date desc, id desc',
        'limit'  => $limit,
        'offset' => $offset,
    ]
);

if (!is_array($rows)) {
    error_log('get-blog-posts.php: search_read failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Could not load blog posts.'], 500);
}

$posts = [];
foreach ($rows as $r) {
    $posts[] = [
        'id'           => $r['id'],
        'slug'         => $r['slug'] ?? '',
        'title'        => $r['name'] ?? '',
        'excerpt'      => $r['excerpt'] ?? '',
        'category'     => (string) ($r['category'] ?? ''),
        'author'       => (string) ($r['author'] ?? ''),
        'publish_date' => $r['publish_date'] ?? '',
        'image_url'    => 'get-blog-image.php?id=' . (int) $r['id'],
    ];
}

$json = json_encode(['status' => 'success', 'posts' => $posts]);
@file_put_contents($cacheFile, $json, LOCK_EX);

header('Content-Type: application/json');
echo $json;
