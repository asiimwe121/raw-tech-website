<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['status' => 'error', 'message' => 'Invalid request method.'], 405);
}

// 10-minute cache — open positions don't change minute to minute, and this
// reuses the same odoo_connect()/odoo_call() bridge as the blog and comment
// endpoints (see config.php).
$cacheFile = sys_get_temp_dir() . '/raw_careers_list.json';
if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 600) {
    $cached = @file_get_contents($cacheFile);
    if ($cached !== false && $cached !== '') {
        header('Content-Type: application/json');
        echo $cached;
        exit;
    }
}

$uid = odoo_connect();
if (!$uid) {
    error_log('get-careers.php: odoo_connect failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Could not load open positions.'], 500);
}

// website_published mirrors the same "Published" toggle you already use on
// the Job Positions kanban in Recruitment — no extra setup needed there.
$rows = odoo_call($uid, 'hr.job', 'search_read',
    [[ [['website_published', '=', true]] ]],
    [
        'fields' => ['name', 'department_id', 'address_id', 'no_of_recruitment', 'description', 'website_url'],
        'order'  => 'name asc',
    ]
);

if (!is_array($rows)) {
    error_log('get-careers.php: search_read failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Could not load open positions.'], 500);
}

// A many2one field comes back over JSON-RPC as [id, "Display Name"], or
// false when empty — pull just the name out.
function raw_m2o_name($val) {
    return (is_array($val) && isset($val[1])) ? $val[1] : '';
}

$jobs = [];
foreach ($rows as $r) {
    $websiteUrl = $r['website_url'] ?? '';
    $jobs[] = [
        'id'          => $r['id'],
        'title'       => $r['name'] ?? '',
        'department'  => raw_m2o_name($r['department_id'] ?? false),
        'location'    => raw_m2o_name($r['address_id'] ?? false),
        'openings'    => (int) ($r['no_of_recruitment'] ?? 1),
        // hr.job's description can be plain text or HTML depending on your
        // Odoo version — the frontend renders it with white-space:pre-wrap
        // so it looks right either way, without assuming which.
        'description' => $r['description'] ?? '',
        // Odoo's own public job page (with its resume-upload apply form) —
        // we link out to it rather than re-building an apply form here.
        'apply_url'   => $websiteUrl ? rtrim(ODOO_URL, '/') . $websiteUrl : null,
    ];
}

$json = json_encode(['status' => 'success', 'jobs' => $jobs]);
@file_put_contents($cacheFile, $json, LOCK_EX);

header('Content-Type: application/json');
echo $json;
