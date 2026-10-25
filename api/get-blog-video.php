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

// Cache the decoded video on disk for an hour so scrubbing/re-watching
// doesn't round-trip to Odoo (and doesn't re-run base64_decode on a large
// blob for every byte range a video player asks for).
$ver       = isset($_GET['v']) ? preg_replace('/[^a-zA-Z0-9]/', '', (string) $_GET['v']) : '';
$cacheFile = sys_get_temp_dir() . '/raw_blog_video_' . $id . ($ver !== '' ? '_' . $ver : '') . '.bin';

if (!is_file($cacheFile) || (time() - filemtime($cacheFile)) >= 3600) {
    $uid = odoo_connect();
    if (!$uid) {
        error_log('get-blog-video.php: odoo_connect failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
        http_response_code(502);
        exit;
    }

    $rows = odoo_call($uid, 'rawtech.blog.post', 'search_read',
        [[ [['id', '=', $id], ['published', '=', true]] ]],
        ['fields' => ['video'], 'limit' => 1],
        180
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

    raw_atomic_write($cacheFile, $binary);
    unset($binary, $rows);   // free the decoded copy before streaming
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

// Video players request byte ranges to support seeking/scrubbing - without
// this, <video> playback works but the seek bar won't.
// Handles "bytes=a-b", "bytes=a-" and the suffix form "bytes=-n" (the last n bytes,
// which some players use to read an MP4's index from the end of the file).
if (isset($_SERVER['HTTP_RANGE']) && preg_match('/^bytes=(\d*)-(\d*)$/', trim($_SERVER['HTTP_RANGE']), $m)) {
    if ($m[1] === '' && $m[2] !== '') {
        $start = max(0, $size - (int) $m[2]);
    } else {
        if ($m[1] !== '') $start = (int) $m[1];
        if ($m[2] !== '') $end   = (int) $m[2];
    }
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

// Stream straight to the client: no PHP output buffers, no execution time limit.
while (ob_get_level() > 0) { @ob_end_clean(); }
@set_time_limit(0);

$fh = fopen($cacheFile, 'rb');
fseek($fh, $start);
$remaining = $end - $start + 1;
$chunkSize = 65536;
while ($remaining > 0 && !feof($fh)) {
    $read = ($remaining > $chunkSize) ? $chunkSize : $remaining;
    echo fread($fh, $read);
    $remaining -= $read;
    flush();
    if (connection_aborted()) break;   // viewer closed the player / scrubbed away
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
