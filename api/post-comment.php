<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['status' => 'error', 'message' => 'Invalid method.'], 405);
}

$input = $_POST;
if (empty($input)) {
    $raw  = file_get_contents('php://input');
    $json = json_decode($raw, true);
    if (is_array($json)) $input = $json;
}

$name    = trim((string) ($input['name']    ?? ''));
$email   = trim((string) ($input['email']   ?? ''));
$comment = trim((string) ($input['comment'] ?? ''));
$company  = trim((string) ($input['company']   ?? ''));
$jobTitle = trim((string) ($input['job_title'] ?? ''));
$page    = trim((string) ($input['page']    ?? 'home'));
if ($page === '' || mb_strlen($page) > 100) $page = 'home';

if ($name === '' || $email === '' || $comment === '') {
    json_response(['status' => 'error', 'message' => 'All fields are required.'], 400);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    json_response(['status' => 'error', 'message' => 'Invalid email address.'], 400);
}
if (mb_strlen($name) > 100) {
    json_response(['status' => 'error', 'message' => 'Name is too long.'], 400);
}
if (mb_strlen($company) > 150 || mb_strlen($jobTitle) > 150) {
    json_response(['status' => 'error', 'message' => 'Company or job title is too long.'], 400);
}
if (mb_strlen($comment) > 3000) {
    json_response(['status' => 'error', 'message' => 'Comment is too long.'], 400);
}

// Honeypot: bots fill the hidden "website" field. Pretend success, store nothing.
if (!empty($input['website'])) {
    json_response(['status' => 'success', 'message' => 'Thank you! Your comment will appear after review.']);
}

$uid = odoo_connect();
if (!$uid) {
    error_log('post-comment.php: odoo_connect failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Sorry, we could not post your comment right now. Please try again shortly.'], 500);
}

$id = odoo_call($uid, 'rawtech.comment', 'create', [[[
    'name'     => $name,
    'email'    => $email,
    'company'  => $company,
    'job_title' => $jobTitle,
    'comment'  => $comment,
    'page'     => $page,
    'approved' => false,
]]]);

if (is_int($id) && $id > 0) {
    json_response(['status' => 'success', 'message' => 'Thank you! Your comment will appear after review.']);
}

error_log('post-comment.php: create failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
json_response(['status' => 'error', 'message' => 'Sorry, we could not post your comment right now. Please try again shortly.'], 500);
