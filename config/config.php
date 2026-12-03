<?php
/**
 * Global Configuration Settings
 */

// Protect direct script access
if (!defined('SECURE_ACCESS')) {
    define('SECURE_ACCESS', true);
}

// Start Session if not already started
if (session_status() === PHP_SESSION_NONE) {
    // Session security configurations
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    // If running on HTTPS, set secure cookie
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', 1);
    }
    session_start();
}

// Set timezone
date_default_timezone_set('Asia/Dhaka'); // Default timezone matching requirements

// Determine Base URL dynamically
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$scriptName = ($scriptName === '/') ? '' : $scriptName;
$baseUrl = $protocol . $host . $scriptName;

// If inside admin/ or ajax/ subfolder, adjust Base URL to project root
if (preg_match('/\/admin(\/|$)/', $_SERVER['SCRIPT_NAME'])) {
    // Remove /admin from end of path
    $baseUrl = preg_replace('/\/admin.*$/', '', $baseUrl);
} elseif (preg_match('/\/ajax(\/|$)/', $_SERVER['SCRIPT_NAME'])) {
    $baseUrl = preg_replace('/\/ajax.*$/', '', $baseUrl);
}

define('BASE_URL', rtrim($baseUrl, '/') . '/');

// Include Database connection
require_once __DIR__ . '/db.php';
?>
