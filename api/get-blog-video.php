<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    exit;
}

// Cache the decoded video on disk for an hour so scrubbing/re-watching
// doesn't round-trip to Odoo (and doesn't re-run base64_decode on a large
// blob for every byte range a video player asks for).
$cacheFile = sys_get_temp_dir() . '/raw_blog_video_' . $id . '.bin';

if (!is_file($cacheFile) || (time() - filemtime($cacheFile)) >= 3600) {
    $uid = odoo_connect();
    if (!$uid) {
        error_log('get-blog-video.php: odoo_connect failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
        http_response_code(502);
        exit;
    }

    $rows = odoo_call($uid, 'rawtech.blog.post', 'search_read',
        [[ [['id', '=', $id], ['published', '=', true]] ]],
        ['fields' => ['video'], 'limit' => 1]
    );

    if (!is_array($rows) || empty($rows) || empty($rows[0]['video'])) {
        http_response_code(404);
        exit;
    }

    $binary = base64_decode($rows[0]['video'], true);
    if ($binary === false) {
        http_response_code(500);
        exit;
    }

    @file_put_contents($cacheFile, $binary, LOCK_EX);
}

$size = filesize($cacheFile);
if ($size === false) {
    http_response_code(500);
    exit;
}

header('Content-Type: ' . raw_video_sniff_mime($cacheFile));
header('Accept-Ranges: bytes');
header('Cache-Control: public, max-age=86400');

$start = 0;
$end   = $size - 1;

// Video players request byte ranges to support seeking/scrubbing — without
// this, <video> playback works but the seek bar won't.
if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
    if ($m[1] !== '') $start = (int) $m[1];
    if ($m[2] !== '') $end   = (int) $m[2];
    $end = min($end, $size - 1);

    if ($start > $end || $start >= $size) {
        header('Content-Range: bytes */' . $size);
        http_response_code(416);
        exit;
    }

    http_response_code(206);
    header('Content-Range: bytes ' . $start . '-' . $end . '/' . $size);
}

header('Content-Length: ' . ($end - $start + 1));

$fh = fopen($cacheFile, 'rb');
fseek($fh, $start);
$remaining = $end - $start + 1;
$chunkSize = 8192;
while ($remaining > 0 && !feof($fh)) {
    $read = ($remaining > $chunkSize) ? $chunkSize : $remaining;
    echo fread($fh, $read);
    $remaining -= $read;
    flush();
}
fclose($fh);

function raw_video_sniff_mime($path) {
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $path);
        finfo_close($finfo);
        if ($mime) return $mime;
    }
    return 'video/mp4';
}
