<?php
/**
 * Admin Secure Login Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: " . BASE_URL . "admin/index.php");
    exit;
}

$error = '';
$csrf_token = generate_csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF verification
    $submitted_csrf = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $error = 'Security check failed. Please refresh and try again.';
    } else {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password.';
        } else {
            try {
                // Fetch admin from DB
                $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
                $stmt->execute([$username]);
                $admin = $stmt->fetch();

                if ($admin && password_verify($password, $admin['password'])) {
                    // Password matches. Set up session variables
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    $_SESSION['admin_role'] = $admin['role'];

                    // Regenerate session ID for extra safety against hijacking
                    session_regenerate_id(true);

                    header("Location: " . BASE_URL . "admin/index.php");
                    exit;
                } else {
                    $error = 'Invalid username or password configuration.';
                }
            } catch (PDOException $e) {
                error_log("Login error: " . $e->getMessage());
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
    <title>Admin Login | <?php echo clean($admin_site_name); ?></title>
    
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
            <div class="col-md-5">
                
                <!-- Logo brand indicator -->
                <div class="text-center mb-4">
                    <span class="fs-3 fw-bold text-dark">
                        <i class="bi bi-airplane-engines text-primary-color me-2"></i><?php echo clean($admin_site_name); ?> Dashboard
                    </span>
                    <p class="text-muted small">Access authorized travel files & bookings logs</p>
                </div>

                <!-- Login Card -->
                <div class="card border-0 shadow-lg p-4" style="border-radius: var(--border-radius-md);">
                    <div class="card-body">
                        <h4 class="fw-bold mb-3">Sign In</h4>
                        <p class="text-muted small mb-4">Input your security administrator credentials to connect.</p>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger" style="border-radius: 8px; font-size: 0.85rem;" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo clean($error); ?>
                            </div>
                        <?php endif; ?>

                        <form action="login.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                            <!-- Username -->
                            <div class="form-group-custom mb-3">
                                <label for="username">Username / ID *</label>
                                <input type="text" class="form-control form-control-custom" id="username" name="username" placeholder="Enter username" required autofocus>
                            </div>

                            <!-- Password -->
                            <div class="form-group-custom mb-3">
                                <label for="password">Password *</label>
                                <input type="password" class="form-control form-control-custom" id="password" name="password" placeholder="Enter password" required>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="rememberMe">
                                    <label class="form-check-label small text-muted" for="rememberMe">Keep me signed in</label>
                                </div>
                                <a href="forgot-password" class="small text-primary-color">Recover Password</a>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary-custom py-2 text-white font-medium">
                                    <i class="bi bi-shield-lock-fill me-2"></i>Authenticate Panel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="<?php echo BASE_URL; ?>" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Back to Homepage</a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
