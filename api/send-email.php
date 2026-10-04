<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['status' => 'error', 'message' => 'Invalid request method.'], 405);
}

$input = $_POST;
if (empty($input)) {
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);
    if (is_array($json)) $input = $json;
}

$email = trim($input['Email'] ?? $input['email'] ?? '');
$name  = trim($input['Name']  ?? $input['name']  ?? '');

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['status' => 'error', 'message' => 'A valid email is required.'], 400);
}

if (!defined('BREVO_API_KEY') || BREVO_API_KEY === '' || BREVO_API_KEY === 'YOUR_BREVO_API_KEY_HERE') {
    error_log('send-email.php: BREVO_API_KEY not configured in config.php');
    json_response(['status' => 'error', 'message' => 'Email service is not configured yet.'], 500);
}

$displayName = $name !== '' ? $name : 'there';

// Whether to also add this person to the Brevo mailing list, vs. just
// sending them the "we've received your message" confirmation email.
// Defaults to true so existing callers (the newsletter checkbox) keep
// working unchanged; the contact form now explicitly passes false for
// submitters who didn't opt into the newsletter.
$subscribeRaw = $input['subscribe'] ?? true;
$subscribe = !in_array($subscribeRaw, [false, 'false', '0', 0, ''], true);

$listAdded = false;
if ($subscribe) {
    $listPayload = [
        'email'         => $email,
        'listIds'       => [(int) BREVO_LIST_ID],
        'updateEnabled' => true,
    ];
    if ($name !== '') {
        $listPayload['attributes'] = ['FIRSTNAME' => $name];
    }

    $chList = curl_init('https://api.brevo.com/v3/contacts');
    curl_setopt_array($chList, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($listPayload),
        CURLOPT_HTTPHEADER     => [
            'accept: application/json',
            'content-type: application/json',
            'api-key: ' . BREVO_API_KEY,
        ],
        CURLOPT_TIMEOUT        => 15,
    ]);
    $listResponse = curl_exec($chList);
    $listHttpCode = curl_getinfo($chList, CURLINFO_HTTP_CODE);
    curl_close($chList);

    $listAdded = $listHttpCode >= 200 && $listHttpCode < 300;
    if (!$listAdded) {
        error_log("send-email.php: Brevo contact add failed, http {$listHttpCode}: " . substr((string) $listResponse, 0, 500));
    }
}

if (!defined('BREVO_SENDER_EMAIL') || BREVO_SENDER_EMAIL === '') {
    error_log('send-email.php: BREVO_SENDER_EMAIL not configured in config.php');
    json_response(['status' => 'error', 'message' => 'Email service is not configured yet.'], 500);
}

$emailPayload = [
    'sender' => [
        'name'  => defined('BREVO_SENDER_NAME') ? BREVO_SENDER_NAME : SITE_NAME,
        'email' => BREVO_SENDER_EMAIL,
    ],
    'to' => [
        ['email' => $email, 'name' => $name !== '' ? $name : $email],
    ],
    'subject'     => 'Thanks for reaching out to ' . SITE_NAME,
    'htmlContent' => '<p>Hi ' . htmlspecialchars($displayName, ENT_QUOTES) . ',</p>'
                    . '<p>Thanks for getting in touch with ' . htmlspecialchars(SITE_NAME, ENT_QUOTES) . '. '
                    . 'We\'ve received your details and someone from our team will follow up shortly.</p>'
                    . '<p>&mdash; The ' . htmlspecialchars(SITE_NAME, ENT_QUOTES) . ' team</p>',
];

$chEmail = curl_init('https://api.brevo.com/v3/smtp/email');
curl_setopt_array($chEmail, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($emailPayload),
    CURLOPT_HTTPHEADER     => [
        'accept: application/json',
        'content-type: application/json',
        'api-key: ' . BREVO_API_KEY,
    ],
    CURLOPT_TIMEOUT        => 15,
]);
$emailResponse = curl_exec($chEmail);
$emailHttpCode = curl_getinfo($chEmail, CURLINFO_HTTP_CODE);
curl_close($chEmail);

if ($emailHttpCode >= 200 && $emailHttpCode < 300) {
    json_response(['status' => 'success', 'listAdded' => $listAdded]);
} else {
    error_log("send-email.php: Brevo email send failed, http {$emailHttpCode}: " . substr((string) $emailResponse, 0, 500));
    json_response([
        'status'    => 'error',
        'message'   => 'Could not send confirmation email.',
        'code'      => $emailHttpCode,
        'listAdded' => $listAdded,
    ], 502);
}
