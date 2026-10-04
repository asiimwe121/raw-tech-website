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

$name    = trim($input['Name']    ?? $input['name']    ?? '');
$email   = trim($input['Email']   ?? $input['email']   ?? '');
$phone   = trim($input['Phone']   ?? $input['phone']   ?? '');
$company = trim($input['Company'] ?? $input['company'] ?? '');
$message = trim($input['Message'] ?? $input['message'] ?? '');
$country = trim($input['Country'] ?? $input['country'] ?? '');

if ($name === '' || $email === '') {
    json_response(['status' => 'error', 'message' => 'Name and email are required.'], 400);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['status' => 'error', 'message' => 'Please enter a valid email address.'], 400);
}

$uid = odoo_connect();
if (!$uid) {
    json_response(['status' => 'error', 'message' => 'Could not connect to Odoo.'], 500);
}

$lead_data = [
    'name'          => 'Website Lead: ' . $name,
    'contact_name'  => $name,
    'email_from'    => $email,
    'phone'         => $phone,
    'partner_name'  => $company,
    'description'   => ($message ?: '') . "\nCountry: " . ($country ?: ''),
];

$lead_id = odoo_call($uid, 'crm.lead', 'create', [[$lead_data]]);

if (is_int($lead_id) && $lead_id > 0) {
    json_response(['status' => 'success', 'lead_id' => $lead_id]);
} else {
    json_response(['status' => 'error', 'message' => 'Odoo rejected the lead.'], 500);
}
?>