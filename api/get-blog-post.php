<?php
require_once __DIR__ . '/config.php';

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
    ['fields' => ['id', 'name', 'excerpt', 'content', 'category', 'author', 'publish_date', 'video_filename'], 'limit' => 1]
);

if (!is_array($rows)) {
    error_log('get-blog-post.php: search_read failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Could not load this post.'], 500);
}

if (empty($rows)) {
    json_response(['status' => 'error', 'message' => 'Post not found.'], 404);
}

$r = $rows[0];
$post = [
    'id'           => $r['id'],
    'title'        => $r['name'] ?? '',
    'excerpt'      => $r['excerpt'] ?? '',
    'content'      => $r['content'] ?? '',
    'category'     => (string) ($r['category'] ?? ''),
    'author'       => (string) ($r['author'] ?? ''),
    'publish_date' => $r['publish_date'] ?? '',
    'image_url'    => 'get-blog-image.php?id=' . (int) $r['id'],
    // video_filename is a cheap Char field, unlike 'video' itself (a base64
    // blob) — its presence tells us whether to show a video player at all.
    'video_url'    => !empty($r['video_filename']) ? ('get-blog-video.php?id=' . (int) $r['id']) : null,
];

$json = json_encode(['status' => 'success', 'post' => $post]);
@file_put_contents($cacheFile, $json, LOCK_EX);

header('Content-Type: application/json');
echo $json;
