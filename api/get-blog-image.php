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
    http_response_code(405);
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    exit;
}

// Cache the decoded bytes on disk for an hour so repeat visits to the same
// post don't round-trip to Odoo just to re-fetch its own cover image.
// ?v= (from write_date) is part of the cache key, so editing the cover image in
// Odoo is picked up straight away instead of after the 1h cache expires.
$ver       = isset($_GET['v']) ? preg_replace('/[^a-zA-Z0-9]/', '', (string) $_GET['v']) : '';
$cacheFile = sys_get_temp_dir() . '/raw_blog_image_' . $id . ($ver !== '' ? '_' . $ver : '') . '.bin';
if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 3600) {
    header('Content-Type: ' . (raw_sniff_mime($cacheFile)));
    header('Cache-Control: public, max-age=86400');
    readfile($cacheFile);
    exit;
}

$uid = odoo_connect();
if (!$uid) {
    error_log('get-blog-image.php: odoo_connect failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    http_response_code(502);
    exit;
}

$rows = odoo_call($uid, 'rawtech.blog.post', 'search_read',
    [[ [['id', '=', $id], ['published', '=', true]] ]],
    ['fields' => ['image'], 'limit' => 1],
    60
);

if (!is_array($rows) || empty($rows) || empty($rows[0]['image'])) {
    http_response_code(404);
    exit;
}

$binary = base64_decode($rows[0]['image'], true);
if ($binary === false) {
    http_response_code(500);
    exit;
}

raw_atomic_write($cacheFile, $binary);

header('Content-Type: ' . raw_sniff_mime_bytes($binary));
header('Cache-Control: public, max-age=86400');
echo $binary;

// Odoo's fields.Image always re-encodes to JPEG or PNG, but we sniff the
// real bytes rather than assume, so the browser gets an accurate type.
function raw_sniff_mime_bytes($binary) {
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_buffer($finfo, $binary);
        finfo_close($finfo);
        if ($mime) return $mime;
    }
    return 'image/jpeg';
}

function raw_sniff_mime($path) {
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $path);
        finfo_close($finfo);
        if ($mime) return $mime;
    }
    return 'image/jpeg';
}
