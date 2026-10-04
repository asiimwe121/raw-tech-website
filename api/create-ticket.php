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
$subject = trim($input['Subject'] ?? $input['subject'] ?? 'Website Support Request');
$message = trim($input['Message'] ?? $input['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    json_response(['status' => 'error', 'message' => 'Name, email and message are required.'], 400);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['status' => 'error', 'message' => 'Please enter a valid email address.'], 400);
}

$uid = odoo_connect();
if (!$uid) {
    json_response(['status' => 'error', 'message' => 'Could not connect to Odoo.'], 500);
}

$ticket_id = odoo_call($uid, 'helpdesk.ticket', 'create', [[
    'name'         => $subject,
    'partner_name' => $name,
    'partner_email'=> $email,
    'description'  => $message,
]]);

if (is_int($ticket_id) && $ticket_id > 0) {
    json_response(['status' => 'success', 'ticket_id' => $ticket_id]);
} else {
    json_response(['status' => 'error', 'message' => 'Odoo rejected the ticket.'], 500);
}
?>