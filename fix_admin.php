<?php
/**
 * Admin Credentials Fixer Utility Tool - AeroVisa & Travels
 * This script inserts or resets the default administrator account.
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

echo "<h2>AeroVisa Admin Credentials Reset Tool</h2>";

try {
    // 1. Ensure the admins table exists (in case database.sql was not fully imported)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `admins` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `username` VARCHAR(50) NOT NULL UNIQUE,
          `password` VARCHAR(255) NOT NULL,
          `email` VARCHAR(100) NOT NULL UNIQUE,
          `role` VARCHAR(20) NOT NULL DEFAULT 'Admin',
          `permissions` TEXT NULL,
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "<p style='color: green;'>✓ Checked/Created `admins` table successfully.</p>";

    // 2. Generate a fresh hash for the password "adminPassword123"
    $default_username = 'admin';
    $default_password = 'adminPassword123';
    $default_email = 'admin@travelagency.com';
    
    $hashed_password = password_hash($default_password, PASSWORD_BCRYPT);

    // 3. Check if user already exists
    $check_stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
    $check_stmt->execute([$default_username]);
    $admin_id = $check_stmt->fetchColumn();

    if ($admin_id) {
        // Update password for existing user
        $update_stmt = $pdo->prepare("UPDATE admins SET password = ?, email = ?, role = 'SuperAdmin' WHERE id = ?");
        $update_stmt->execute([$hashed_password, $default_email, $admin_id]);
        echo "<p style='color: green;'>✓ Found existing user '<strong>{$default_username}</strong>'. Password successfully updated!</p>";
    } else {
        // Insert new admin user
        $insert_stmt = $pdo->prepare("INSERT INTO admins (username, password, email, role, permissions) VALUES (?, ?, ?, 'SuperAdmin', 'all')");
        $insert_stmt->execute([$default_username, $hashed_password, $default_email]);
        echo "<p style='color: green;'>✓ Created new admin user '<strong>{$default_username}</strong>' successfully!</p>";
    }

    echo "<div style='background: #eef5f3; padding: 15px; border-radius: 8px; border: 1px solid #d8e2dc; margin-top: 20px;'>";
    echo "<strong>Login Credentials:</strong><br>";
    echo "• Username: <code>{$default_username}</code><br>";
    echo "• Password: <code>{$default_password}</code><br>";
    echo "• Login URL: <a href='admin/login.php' target='_blank'>admin/login.php</a>";
    echo "</div>";
    
    echo "<p style='color: red; margin-top: 20px;'><strong>IMPORTANT:</strong> For security reasons, please delete this <code>fix_admin.php</code> file from your server after successful login.</p>";

} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p>Please ensure that your MySQL server is running, the database exists, and the credentials in <code>config/db.php</code> are correct.</p>";
}
?>
