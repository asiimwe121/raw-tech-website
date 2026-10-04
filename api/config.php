<?php

define('ODOO_URL',      'https://app.rawtechnologyug.com');
define('ODOO_DB',       'rawtechnologyug.com');
define('ODOO_USER',     'rawtechtravel@gmail.com');   
define('ODOO_API_KEY',  'ODOO-API-KEY-HERE'); // Replace with your actual Odoo API key

define('BREVO_API_KEY', 'BREVO-API-KEY-HERE'); // Replace with your
define('BREVO_LIST_ID', '2');                         

define('BREVO_SENDER_EMAIL', 'support@rawtechnologyug.com'); 
define('BREVO_SENDER_NAME',  'RAW Technology');

define('HF_API_TOKEN',  'HF-API-TOKEN-HERE'); // Replace with your    
define('HF_MODEL',      'meta-llama/Llama-3.1-8B-Instruct');

define('SITE_NAME',     'RAW Technology');
define('ADMIN_EMAIL',   'support@rawtechnologyug.com');

if (basename($_SERVER['PHP_SELF']) === 'config.php') {
    http_response_code(403);
    exit('Access denied.');
}

define('RAW_ALLOWED_ORIGIN', '*');
raw_cors();

function raw_cors() {
    header('Access-Control-Allow-Origin: ' . (defined('RAW_ALLOWED_ORIGIN') ? RAW_ALLOWED_ORIGIN : '*'));
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    header('Vary: Origin');
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}

function json_response($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}



$GLOBALS['ODOO_LAST_ERROR'] = null;

function odoo_jsonrpc($url, $service, $method, $args) {
    $payload = [
        'jsonrpc' => '2.0',
        'method'  => 'call',
        'params'  => [
            'service' => $service,
            'method'  => $method,
            'args'    => $args,
        ],
        'id' => mt_rand(1, 999999999),
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => 15,
    ]);
    $raw       = curl_exec($ch);
    $curlErrno = curl_errno($ch);
    $curlError = curl_error($ch);
    $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($curlErrno !== 0) {
        $GLOBALS['ODOO_LAST_ERROR'] = "curl error ({$curlErrno}): {$curlError}";
        error_log("odoo_jsonrpc({$method}): curl error ({$curlErrno}): {$curlError}");
        return null;
    }
    if ($httpCode !== 200) {
        $GLOBALS['ODOO_LAST_ERROR'] = "http {$httpCode}: " . substr((string) $raw, 0, 500);
        error_log("odoo_jsonrpc({$method}): http {$httpCode}: " . substr((string) $raw, 0, 500));
        return null;
    }

    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        $GLOBALS['ODOO_LAST_ERROR'] = "non-JSON response: " . substr((string) $raw, 0, 500);
        error_log("odoo_jsonrpc({$method}): non-JSON response: " . substr((string) $raw, 0, 500));
        return null;
    }
    if (isset($decoded['error'])) {
        $msg = $decoded['error']['data']['message'] ?? $decoded['error']['message'] ?? 'unknown Odoo error';
        $GLOBALS['ODOO_LAST_ERROR'] = "{$method}: {$msg}";
        error_log("odoo_jsonrpc({$method}): Odoo returned an error: {$msg}");
        return null;
    }

    return array_key_exists('result', $decoded) ? $decoded['result'] : null;
}

function odoo_connect() {
    $result = odoo_jsonrpc(
        ODOO_URL . '/jsonrpc',
        'common',
        'authenticate',
        [ODOO_DB, ODOO_USER, ODOO_API_KEY, []]
    );
    if (!is_int($result)) {
        
        if ($result === false) {
            error_log('odoo_connect(): Odoo rejected ODOO_USER/ODOO_API_KEY (authenticate returned false).');
        }
        return null;
    }
    return $result;
}

function odoo_call($uid, $model, $method, $args = [], $kwargs = []) {
    $params = array_merge([ODOO_DB, $uid, ODOO_API_KEY, $model, $method], $args, [$kwargs]);
    return odoo_jsonrpc(ODOO_URL . '/jsonrpc', 'object', 'execute_kw', $params);
}
?>