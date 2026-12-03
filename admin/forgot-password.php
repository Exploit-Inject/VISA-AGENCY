<?php
/**
 * Admin Secure Forgot Password Recovery Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Define a fallback offline Master Recovery Key for administrators (normally configured in config/config.php)
if (!defined('MASTER_RECOVERY_KEY')) {
    define('MASTER_RECOVERY_KEY', 'AERO_SECURE_RECOVERY_2026');
}

$error = '';
$success = '';
$csrf_token = generate_csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted_csrf = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $error = 'Security check failed. Please try again.';
    } else {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $recovery_key = trim($_POST['recovery_key']);
        $new_password = trim($_POST['new_password']);
        $confirm_password = trim($_POST['confirm_password']);

        if (empty($username) || empty($email) || empty($recovery_key) || empty($new_password)) {
            $error = 'Please complete all required fields.';
        } elseif ($recovery_key !== MASTER_RECOVERY_KEY) {
            $error = 'Invalid Master Recovery Key. Please check config constants.';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } elseif (strlen($new_password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else {
            try {
                // Verify admin credentials match username and email
                $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ? AND email = ? LIMIT 1");
                $stmt->execute([$username, $email]);
                $admin = $stmt->fetch();

                if ($admin) {
                    // Update password in DB
                    $hashed_pwd = password_hash($new_password, PASSWORD_BCRYPT);
                    $update_stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
                    $update_stmt->execute([$hashed_pwd, $admin['id']]);

                    $success = 'Password successfully reset! You can now log in.';
                } else {
                    $error = 'No matching administrator account found with those details.';
                }
            } catch (PDOException $e) {
                error_log("Password recovery database error: " . $e->getMessage());
                $error = 'Database error occurred. Please contact system admin.';
            }
        }
    }
}
?>
<?php
$admin_site_name = get_setting('site_name', 'AeroVisa & Travels');
$admin_site_favicon = get_setting('favicon_url', '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recover Password | <?php echo clean($admin_site_name); ?></title>
    
    <!-- Favicon -->
    <?php if (!empty($admin_site_favicon)): ?>
        <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL . clean($admin_site_favicon); ?>">
    <?php else: ?>
        <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL; ?>assets/images/favicon-default.png">
    <?php endif; ?>

    <!-- Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body class="bg-soft d-flex align-items-center" style="min-height: 100vh;">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                
                <!-- Logo brand indicator -->
                <div class="text-center mb-4">
                    <span class="fs-3 fw-bold text-dark">
                        <i class="bi bi-airplane-engines text-primary-color me-2"></i><?php echo clean($admin_site_name); ?> Recovery
                    </span>
                    <p class="text-muted small">Secure Offline Admin Recovery Panel</p>
                </div>

                <!-- Recovery Card -->
                <div class="card border-0 shadow-lg p-4" style="border-radius: var(--border-radius-md);">
                    <div class="card-body">
                        <h4 class="fw-bold mb-2">Reset Password</h4>
                        <p class="text-muted small mb-4">Provide your details along with the Master Recovery Key configured in the system constants.</p>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger" style="border-radius: 8px; font-size: 0.85rem;" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo clean($error); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success" style="border-radius: 8px; font-size: 0.85rem;" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i> <?php echo clean($success); ?>
                            </div>
                        <?php endif; ?>

                        <form action="forgot-password.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group-custom">
                                        <label for="username">Admin Username *</label>
                                        <input type="text" class="form-control form-control-custom" id="username" name="username" placeholder="e.g. admin" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group-custom">
                                        <label for="email">Account Email *</label>
                                        <input type="email" class="form-control form-control-custom" id="email" name="email" placeholder="admin@domain.com" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Master Recovery Key -->
                            <div class="form-group-custom mb-3">
                                <label for="recovery_key">Master Recovery Key *</label>
                                <input type="text" class="form-control form-control-custom" id="recovery_key" name="recovery_key" placeholder="Enter configured recovery key constant" required>
                                <div class="form-text small text-muted">Hint: Pre-configured Master Key is: <strong>AERO_SECURE_RECOVERY_2026</strong></div>
                            </div>

                            <hr class="my-4" style="border-top: 1px solid var(--border-color); opacity: 1;">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group-custom">
                                        <label for="new_password">New Password *</label>
                                        <input type="password" class="form-control form-control-custom" id="new_password" name="new_password" placeholder="Min 6 characters" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group-custom">
                                        <label for="confirm_password">Confirm New Password *</label>
                                        <input type="password" class="form-control form-control-custom" id="confirm_password" name="confirm_password" placeholder="Confirm password" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid mt-3">
                                <button type="submit" class="btn btn-primary-custom py-2 text-white font-medium">
                                    <i class="bi bi-check-circle-fill me-2"></i>Reset Credentials
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="login" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to Admin Sign In</a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
