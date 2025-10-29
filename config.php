<?php
// config.php - central config and DB connection (mysqli)
// session cookie hardening + DB connection + helper e()

// Session security
ini_set('session.use_strict_mode', 1);

$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '', // set your domain in production
    'secure' => $secure,
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

// Database connection (single place)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'blog';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    // in production, log error and show friendly message
    error_log("DB connect error: " . $mysqli->connect_error);
    die('Database connection failed.');
}
$mysqli->set_charset('utf8mb4');

// Simple escape helper
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Rate limiting placeholder (replace with Redis or memcached in production)
function checkRateLimit($key, $limit = 10, $window = 60) {
    static $attempts = [];
    $now = time();
    if (!isset($attempts[$key])) $attempts[$key] = [];
    // remove expired
    $attempts[$key] = array_filter($attempts[$key], fn($t) => $t > $now - $window);
    if (count($attempts[$key]) >= $limit) return false;
    $attempts[$key][] = $now;
    return true;
}
