<?php
/**
 * Admin Secure Logout - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';

// Unset all session data
$_SESSION = array();

// If session cookie is used, delete it
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect to login page
header("Location: " . BASE_URL . "admin/login.php");
exit;
?>
