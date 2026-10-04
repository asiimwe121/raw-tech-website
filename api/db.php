<?php

define('RAW_ALLOWED_ORIGIN', '*'); 
header('Access-Control-Allow-Origin: ' . RAW_ALLOWED_ORIGIN);
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Vary: Origin');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'YOUR_CPANEL_DB_NAME');      
define('DB_USER', 'YOUR_CPANEL_DB_USER');      
define('DB_PASS', 'YOUR_CPANEL_DB_PASSWORD');  

$GLOBALS['DB_LAST_ERROR'] = null;

function db_connect() {
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        // NOTE: previously this swallowed $e->getMessage() entirely, so a
        // bad DB name/user/pass or unreachable DB host always looked
        // identical to every other failure downstream. Now the real reason
        // is available to callers via $GLOBALS['DB_LAST_ERROR'].
        $GLOBALS['DB_LAST_ERROR'] = $e->getMessage();
        error_log('db_connect(): ' . $e->getMessage());
        return null;
    }
}
?>
