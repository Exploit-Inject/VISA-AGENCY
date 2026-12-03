<?php
/**
 * Database Connection configuration using PDO
 */

$lock_file = __DIR__ . '/installed.lock';
if (!file_exists($lock_file)) {
    if (basename($_SERVER['PHP_SELF']) !== 'install.php') {
        $project_path = str_replace('\\', '/', realpath(__DIR__ . '/..'));
        $script_path = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']));
        $relative_dir = str_replace($project_path, '', dirname($script_path));
        $levels = substr_count(trim($relative_dir, '/'), '/');
        if (trim($relative_dir, '/') !== '') {
            $levels += 1;
        }
        $redir_prefix = str_repeat('../', $levels);
        header("Location: " . $redir_prefix . "install.php");
        exit;
    }
}

if (!defined('SECURE_ACCESS')) {
    define('SECURE_ACCESS', true);
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'visa_db');
define('DB_CHARSET', 'utf8mb4');

define('LICENSE_KEY', '1050-4C65-70C3-6E7C');

// License verification check
require_once __DIR__ . '/LicenseVerifier.php';
LicenseVerifier::check('visa_agency', __FILE__);

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed: " . $e->getMessage());
}
?>