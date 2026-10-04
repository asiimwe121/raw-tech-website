<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['status' => 'error', 'message' => 'Invalid request method.'], 405);
}

$input = $_POST;
if (empty($input)) {
    $raw  = file_get_contents('php://input');
    $json = json_decode($raw, true);
    if (is_array($json)) $input = $json;
}

// ---- Core contact fields --------------------------------------------------
$name    = trim((string) ($input['Name']    ?? $input['name']    ?? ''));
$email   = trim((string) ($input['Email']   ?? $input['email']   ?? $input['work_email'] ?? ''));
$phone   = trim((string) ($input['Phone']   ?? $input['phone']   ?? $input['work_phone'] ?? ''));
$company = trim((string) ($input['Company'] ?? $input['company'] ?? $input['company_name'] ?? ''));
$message = trim((string) ($input['Message'] ?? $input['message'] ?? $input['Details'] ?? ''));

// ---- Source / page metadata (sent as top-level POST fields by the site) ---
$source  = trim((string) ($input['source'] ?? ''));
$pageUrl = trim((string) ($input['page']   ?? ''));

// ---- IoT / quote-specific fields from the pricing form --------------------
$lookingFor      = trim((string) ($input['looking_for']      ?? ''));
$simCount        = trim((string) ($input['sim_count_12mo']   ?? ''));
$dataUsage       = trim((string) ($input['avg_data_usage']   ?? ''));
$devicesDeployed = trim((string) ($input['devices_deployed'] ?? ''));
$iotp            = trim((string) ($input['iotp-t']           ?? $input['iotp_t'] ?? ''));
$countries       = trim((string) ($input['countries']        ?? ''));
$heardAbout      = trim((string) ($input['heard_about']      ?? ''));
$countryCode     = trim((string) ($input['phone_country_code'] ?? ''));
$newsletter      = trim((string) ($input['newsletter']       ?? ''));
$privacyConsent  = trim((string) ($input['privacy_consent']  ?? ''));

if ($name === '' || $email === '') {
    json_response(['status' => 'error', 'message' => 'Name and email are required.'], 400);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['status' => 'error', 'message' => 'Please enter a valid email address.'], 400);
}

// ---- Build a structured "details" block -----------------------------------
// The rawtech.quote.request model only has a `details` Text field, so we pack
// all the extra pricing-form answers into it in a readable "Key: value" layout.
$lines   = [];
$lines[] = '=== Website Quote Request ===';
if ($lookingFor)      $lines[] = 'Looking for: '        . $lookingFor;
if ($simCount)        $lines[] = 'SIMs (12 months): '   . $simCount;
if ($dataUsage)       $lines[] = 'Avg data usage: '     . $dataUsage;
if ($devicesDeployed) $lines[] = 'Devices deployed: '   . $devicesDeployed;
if ($iotp)            $lines[] = 'IoT type: '           . $iotp;
if ($countries)       $lines[] = 'Countries: '          . $countries;
if ($heardAbout)      $lines[] = 'Heard about us via: ' . $heardAbout;
if ($countryCode)     $lines[] = 'Phone country code: ' . $countryCode;
if ($newsletter)      $lines[] = 'Newsletter opt-in: '  . $newsletter;
if ($privacyConsent)  $lines[] = 'Privacy consent: '    . $privacyConsent;
if ($pageUrl)         $lines[] = 'Page URL: '           . $pageUrl;
if ($source)          $lines[] = 'Form source: '        . $source;
if ($message) {
    $lines[] = '';
    $lines[] = 'Message:';
    $lines[] = $message;
}
$details = implode("\n", $lines);

// ---- Push to Odoo ---------------------------------------------------------
$uid = odoo_connect();
if (!$uid) {
    error_log('create-quote.php: odoo_connect failed: ' . ($GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown'));
    json_response(['status' => 'error', 'message' => 'Sorry, we could not send your request. Please try again.'], 500);
}

// NOTE: exactly TWO opening brackets on the $args array. Three causes
// "create() takes 2 positional arguments but 6 were given" in Odoo 17.
$id = odoo_call($uid, 'rawtech.quote.request', 'create', [[
    'name'     => mb_substr($name,    0, 150),
    'company'  => mb_substr($company, 0, 150),
    'email'    => mb_substr($email,   0, 150),
    'phone'    => mb_substr($phone,   0, 50),
    'source'   => mb_substr($source,  0, 100),
    'page_url' => mb_substr($pageUrl, 0, 500),
    'details'  => mb_substr($details, 0, 5000),
]]);

if (is_int($id) && $id > 0) {
    json_response(['status' => 'success', 'request_id' => $id]);
}

$errMsg = $GLOBALS['ODOO_LAST_ERROR'] ?? 'unknown';
error_log('create-quote.php: create failed: ' . $errMsg);

$resp = [
    'status'  => 'error',
    'message' => 'Sorry, we could not send your request. Please try again.',
];
if (isset($_GET['debug'])) {
    $resp['odoo_error'] = $errMsg;
}
json_response($resp, 500);