<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['status' => 'error', 'message' => 'Invalid request method.'], 405);
}

$page = isset($_GET['page']) ? trim((string) $_GET['page']) : 'home';
if ($page === '' || mb_strlen($page) > 100) $page = 'home';

// 60-second cache per page so every page view doesn't hit Odoo.
// (New approvals therefore show up within about a minute.)
$cacheFile = sys_get_temp_dir() . '/raw_comments_' . md5($page) . '.json';
if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 60) {
    $cached = @file_get_contents($cacheFile);
    if ($cached !== false && $cached !== '') {
        header('Content-Type: application/json');
        echo $cached;
        exit;
    }
}

$uid = odoo_connect();
if (!$uid) {
    error_log('get-comments.php: odoo_connect failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Could not load comments.'], 500);
}

$rows = odoo_call($uid, 'rawtech.comment', 'search_read',
    [[ [['page', '=', $page], ['approved', '=', true]] ]],
    ['fields' => ['name', 'company', 'job_title', 'comment', 'create_date'], 'order' => 'create_date desc, id desc', 'limit' => 100]
);

if (!is_array($rows)) {
    error_log('get-comments.php: search_read failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Could not load comments.'], 500);
}

$comments = [];
foreach ($rows as $r) {
    $comments[] = [
        'name'       => $r['name'] ?? '',
        'company'    => (string) ($r['company'] ?? ''),
        'job_title'  => (string) ($r['job_title'] ?? ''),
        'comment'    => $r['comment'] ?? '',
        'created_at' => $r['create_date'] ?? '',
    ];
}

$json = json_encode(['status' => 'success', 'comments' => $comments]);
@file_put_contents($cacheFile, $json, LOCK_EX);

header('Content-Type: application/json');
echo $json;
