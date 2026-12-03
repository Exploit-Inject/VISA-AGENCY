<?php
session_start();
mysqli_report(MYSQLI_REPORT_OFF);

$config_file = __DIR__ . '/config/db.php';
$schema_file = __DIR__ . '/database.sql';
$lock_file = __DIR__ . '/config/installed.lock';

// Check if already installed
$already_installed = false;
if (file_exists($lock_file)) {
    $already_installed = true;
}

// Determine dynamic BASE_URL
$script_name = $_SERVER['SCRIPT_NAME'];
$detected_base_url = str_replace('install.php', '', $script_name);

$error = isset($_GET['error']) ? $_GET['error'] : '';
$success = '';
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;

// Basic requirement checks
$php_version = phpversion();
$is_php_ok = version_compare($php_version, '8.0.0', '>=');
$is_config_writable = is_writable(__DIR__ . '/config') || (!file_exists($config_file) && is_writable(__DIR__));
$is_schema_ok = file_exists($schema_file);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$already_installed) {
    if ($step === 1) {
        $db_host = trim($_POST['db_host']);
        $db_user = trim($_POST['db_user']);
        $db_pass = $_POST['db_pass'];
        $db_name = trim($_POST['db_name']);
        
        // Test Connection
        $test_conn = @new mysqli($db_host, $db_user, $db_pass);
        if ($test_conn->connect_error) {
            $error = 'Database Connection Failed: ' . $test_conn->connect_error;
        } else {
            $_SESSION['db_host'] = $db_host;
            $_SESSION['db_user'] = $db_user;
            $_SESSION['db_pass'] = $db_pass;
            $_SESSION['db_name'] = $db_name;
            
            // Create database if not exists
            if (!$test_conn->select_db($db_name)) {
                if (!$test_conn->query("CREATE DATABASE `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
                    $error = 'Failed to create database: ' . $test_conn->error;
                }
            }
            $test_conn->close();
            
            if (empty($error)) {
                header("Location: install.php?step=2");
                exit;
            }
        }
    } elseif ($step === 2) {
        $site_name = trim($_POST['site_name']);
        $admin_email = trim($_POST['admin_email']);
        $admin_username = trim($_POST['admin_username']);
        $admin_pass = $_POST['admin_pass'];
        $license_key = trim($_POST['license_key'] ?? '');
        
        if (empty($site_name) || empty($admin_email) || empty($admin_username) || empty($admin_pass) || empty($license_key)) {
            $error = 'All fields, including License Key, are required.';
        } else {
            // Verify license key
            require_once __DIR__ . '/config/LicenseVerifier.php';
            $verify = LicenseVerifier::verify_only('visa_agency', $license_key);
            if (!$verify['success']) {
                $error = 'License Activation Failed: ' . $verify['message'];
            } else {
                $db_host = $_SESSION['db_host'];
                $db_user = $_SESSION['db_user'];
                $db_pass = $_SESSION['db_pass'];
                $db_name = $_SESSION['db_name'];
            
                // Connect to database
                $conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);
                if ($conn->connect_error) {
                    $error = 'Database Connection Failed during setup: ' . $conn->connect_error;
                } else {
                    if (!file_exists($schema_file)) {
                        $error = 'Database schema file not found in database.sql';
                    } else {
                        $schema_sql = file_get_contents($schema_file);
                        
                        // Parse schema queries
                        $queries = preg_replace('/--.*\n/', '', $schema_sql);
                        $queries = explode(';', $queries);
                        
                        $conn->query("SET FOREIGN_KEY_CHECKS = 0");
                        foreach ($queries as $query) {
                            $query = trim($query);
                            if (!empty($query)) {
                                if (!$conn->query($query)) {
                                    $error = 'Failed running schema query: ' . $conn->error;
                                    break;
                                }
                            }
                        }
                        $conn->query("SET FOREIGN_KEY_CHECKS = 1");
                        
                        if (empty($error)) {
                            // Seed or update admin user
                            $conn->query("DELETE FROM admins WHERE email = '" . $conn->real_escape_string($admin_email) . "' OR username = '" . $conn->real_escape_string($admin_username) . "'");
                            $admin_pass_hash = password_hash($admin_pass, PASSWORD_BCRYPT);
                            $stmt = $conn->prepare("INSERT INTO admins (username, email, password, role, permissions) VALUES (?, ?, ?, 'superadmin', 'all')");
                            $stmt->bind_param("sss", $admin_username, $admin_email, $admin_pass_hash);
                            $stmt->execute();

                            // Write config/db.php
                            $config_content = "<?php\n"
                                             . "/**\n"
                                             . " * Database Connection configuration using PDO\n"
                                             . " */\n\n"
                                             . "\$lock_file = __DIR__ . '/installed.lock';\n"
                                             . "if (!file_exists(\$lock_file)) {\n"
                                             . "    if (basename(\$_SERVER['PHP_SELF']) !== 'install.php') {\n"
                                             . "        \$project_path = str_replace('\\\\', '/', realpath(__DIR__ . '/..'));\n"
                                             . "        \$script_path = str_replace('\\\\', '/', realpath(\$_SERVER['SCRIPT_FILENAME']));\n"
                                             . "        \$relative_dir = str_replace(\$project_path, '', dirname(\$script_path));\n"
                                             . "        \$levels = substr_count(trim(\$relative_dir, '/'), '/');\n"
                                             . "        if (trim(\$relative_dir, '/') !== '') {\n"
                                             . "            \$levels += 1;\n"
                                             . "        }\n"
                                             . "        \$redir_prefix = str_repeat('../', \$levels);\n"
                                             . "        header(\"Location: \" . \$redir_prefix . \"install.php\");\n"
                                             . "        exit;\n"
                                             . "    }\n"
                                             . "}\n\n"
                                             . "if (!defined('SECURE_ACCESS')) {\n"
                                             . "    define('SECURE_ACCESS', true);\n"
                                             . "}\n\n"
                                             . "define('DB_HOST', '" . addslashes($db_host) . "');\n"
                                             . "define('DB_USER', '" . addslashes($db_user) . "');\n"
                                             . "define('DB_PASS', '" . addslashes($db_pass) . "');\n"
                                             . "define('DB_NAME', '" . addslashes($db_name) . "');\n"
                                             . "define('DB_CHARSET', 'utf8mb4');\n\n"
                                             . "define('LICENSE_KEY', '" . addslashes($license_key) . "');\n\n"
                                             . "// License verification check\n"
                                             . "require_once __DIR__ . '/LicenseVerifier.php';\n"
                                             . "LicenseVerifier::check('visa_agency', __FILE__);\n\n"
                                             . "try {\n"
                                             . "    \$dsn = \"mysql:host=\" . DB_HOST . \";dbname=\" . DB_NAME . \";charset=\" . DB_CHARSET;\n"
                                             . "    \$options = [\n"
                                             . "        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,\n"
                                             . "        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,\n"
                                             . "        PDO::ATTR_EMULATE_PREPARES   => false,\n"
                                             . "    ];\n"
                                             . "    \$pdo = new PDO(\$dsn, DB_USER, DB_PASS, \$options);\n"
                                             . "} catch (PDOException \$e) {\n"
                                             . "    error_log(\"Database connection failed: \" . \$e->getMessage());\n"
                                             . "    die(\"Database connection failed: \" . \$e->getMessage());\n"
                                             . "}\n"
                                             . "?>";
                            
                            if (!file_put_contents($config_file, $config_content)) {
                                $error = 'Failed to write config file config/db.php.';
                            } else {
                                // Create installed lock file
                                file_put_contents($lock_file, date('Y-m-d H:i:s'));
                                
                                $_SESSION['install_admin_email'] = $admin_email;
                                $_SESSION['install_admin_username'] = $admin_username;
                                $_SESSION['install_admin_pass'] = $admin_pass;
                                
                                header("Location: install.php?step=3");
                                exit;
                            }
                        }
                    }
                    $conn->close();
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visa & Travel Agency - Premium Installation Wizard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-blue: #0284c7;
            --accent-orange: #f97316;
            --body-bg: #f0fdfa;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --card-bg: rgba(255, 255, 255, 0.95);
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #e0f2fe 0%, #ffedd5 100%);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .main-wrapper {
            width: 100%;
            max-width: 1000px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.8);
        }
        .sidebar-pane {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-logo {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }
        .features-list {
            margin: 40px 0;
            padding: 0;
            list-style: none;
        }
        .feature-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 24px;
        }
        .feature-icon-wrapper {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 10px;
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 16px;
            flex-shrink: 0;
            font-size: 1.1rem;
        }
        .feature-text h6 {
            margin: 0 0 4px 0;
            font-weight: 700;
            font-size: 0.95rem;
        }
        .feature-text p {
            margin: 0;
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.75);
        }
        .content-pane {
            padding: 50px;
        }
        .step-indicators {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            background: #f8fafc;
            padding: 12px 20px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
        }
        .step-indicator-item {
            flex: 1;
            display: flex;
            align-items: center;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            justify-content: center;
        }
        .step-indicator-item.active {
            color: #0284c7;
        }
        .step-indicator-item.completed {
            color: #16a34a;
        }
        .step-indicator-badge {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #cbd5e1;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            margin-right: 8px;
            font-weight: 700;
        }
        .step-indicator-item.active .step-indicator-badge {
            background: #0284c7;
        }
        .step-indicator-item.completed .step-indicator-badge {
            background: #16a34a;
        }
        .step-line {
            width: 25px;
            height: 2px;
            background: #e2e8f0;
            margin: 0 10px;
        }
        .form-label {
            font-weight: 600;
            font-size: 0.88rem;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.92rem;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.08);
            border-color: #0284c7;
        }
        .btn-action {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .btn-action:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(2, 132, 199, 0.3);
            color: white;
        }
        .requirements-grid {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
        }
        .requirement-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 0.85rem;
            border-bottom: 1px dashed #e2e8f0;
        }
        .requirement-row:last-child {
            border-bottom: none;
        }
        .badge-status {
            border-radius: 50px;
            padding: 4px 10px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .badge-status.pass {
            background-color: #dcfce7;
            color: #15803d;
        }
        .badge-status.fail {
            background-color: #fee2e2;
            color: #b91c1c;
        }
        .login-card-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

<div class="main-wrapper">
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-lg-5 sidebar-pane">
            <div>
                <div class="brand-logo">
                    <i class="bi bi-airplane text-white"></i>
                </div>
                <h3 class="fw-bold mb-1">Travel & Visa Agency</h3>
                <p class="text-white-50">Global Visa & Booking Operations Manager</p>
            </div>

            <ul class="features-list">
                <li class="feature-item">
                    <div class="feature-icon-wrapper"><i class="bi bi-passport"></i></div>
                    <div class="feature-text">
                        <h6>Visa Trackers</h6>
                        <p>Track customer visa applications & requirements dynamically.</p>
                    </div>
                </li>
                <li class="feature-item">
                    <div class="feature-icon-wrapper"><i class="bi bi-ticket-perforated"></i></div>
                    <div class="feature-text">
                        <h6>Flight & Hotel Ads</h6>
                        <p>Promote tour plans, air ticket deals & hotel packages.</p>
                    </div>
                </li>
                <li class="feature-item">
                    <div class="feature-icon-wrapper"><i class="bi bi-chat-left-dots"></i></div>
                    <div class="feature-text">
                        <h6>Lead Managers</h6>
                        <p>Handle direct inquiry systems and callback requests.</p>
                    </div>
                </li>
            </ul>

            <div class="text-white-50 small">
                <i class="bi bi-info-circle me-1"></i> Fast local setup with database seeding.
            </div>
        </div>

        <!-- Form Pane -->
        <div class="col-lg-7 content-pane">
            <?php if ($already_installed && $step !== 3): ?>
                <div class="text-center py-5">
                    <div class="text-warning mb-4">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size: 4.5rem;"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Already Configured</h3>
                    <p class="text-muted px-lg-5">
                        The travel portal configuration already exists.
                    </p>
                    <div class="alert alert-warning text-start d-flex mt-4 mx-lg-4">
                        <i class="bi bi-shield-exclamation fs-3 text-warning me-3"></i>
                        <span class="small">
                            To perform a fresh setup, please delete or rename <code>config/installed.lock</code> and refresh this page.
                        </span>
                    </div>
                    <div class="mt-5 mx-lg-4">
                        <a href="<?php echo htmlspecialchars($detected_base_url); ?>" class="btn btn-action w-100 py-3">
                            <i class="bi bi-house-door me-2"></i> Launch Homepage
                        </a>
                    </div>
                </div>
            <?php else: ?>

                <!-- Step Bar -->
                <div class="step-indicators">
                    <div class="step-indicator-item <?php echo $step === 1 ? 'active' : ($step > 1 ? 'completed' : ''); ?>">
                        <div class="step-indicator-badge">1</div>
                        Database
                    </div>
                    <div class="step-line"></div>
                    <div class="step-indicator-item <?php echo $step === 2 ? 'active' : ($step > 2 ? 'completed' : ''); ?>">
                        <div class="step-indicator-badge">2</div>
                        Settings
                    </div>
                    <div class="step-line"></div>
                    <div class="step-indicator-item <?php echo $step === 3 ? 'active' : ''; ?>">
                        <div class="step-indicator-badge">3</div>
                        Ready
                    </div>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                        <i class="bi bi-exclamation-octagon-fill me-3 fs-4"></i>
                        <div class="small fw-semibold"><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($step === 1): ?>
                    <!-- Pre-installation Checks -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-shield-check text-primary me-2"></i>System Requirements Check</h6>
                        <div class="requirements-grid mb-4">
                            <div class="requirement-row">
                                <span class="text-muted"><i class="bi bi-cpu me-2"></i>PHP Version (8.0+ Required)</span>
                                <span class="badge-status <?php echo $is_php_ok ? 'pass' : 'fail'; ?>">
                                    PHP <?php echo $php_version; ?>
                                </span>
                            </div>
                            <div class="requirement-row">
                                <span class="text-muted"><i class="bi bi-folder me-2"></i>Config Writable (<code>/config</code>)</span>
                                <span class="badge-status <?php echo $is_config_writable ? 'pass' : 'fail'; ?>">
                                    <?php echo $is_config_writable ? 'Writable' : 'Access Denied'; ?>
                                </span>
                            </div>
                            <div class="requirement-row">
                                <span class="text-muted"><i class="bi bi-filetype-sql me-2"></i>Schema File (<code>/database.sql</code>)</span>
                                <span class="badge-status <?php echo $is_schema_ok ? 'pass' : 'fail'; ?>">
                                    <?php echo $is_schema_ok ? 'Found' : 'Missing File'; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="install.php?step=1">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-database-fill-gear text-primary me-2"></i>Configure Database Credentials</h6>
                        
                        <div class="mb-3">
                            <label for="db_host" class="form-label">Database Server Host</label>
                            <input type="text" class="form-control" id="db_host" name="db_host" value="localhost" required>
                        </div>

                        <div class="mb-3">
                            <label for="db_user" class="form-label">Database Username</label>
                            <input type="text" class="form-control" id="db_user" name="db_user" value="root" required>
                        </div>

                        <div class="mb-3">
                            <labelHelpers for="db_pass" class="form-label">Database Password</labelHelpers>
                            <input type="password" class="form-control" id="db_pass" name="db_pass" placeholder="Database password (usually empty on XAMPP)">
                        </div>

                        <div class="mb-4">
                            <label for="db_name" class="form-label">Database Name</label>
                            <input type="text" class="form-control" id="db_name" name="db_name" value="visa_db" required>
                            <div class="form-text small mt-1">If the database does not exist, the installer will attempt to create it.</div>
                        </div>

                        <button type="submit" class="btn btn-action w-100 py-3 mt-3" <?php echo ($is_php_ok && $is_config_writable && $is_schema_ok) ? '' : 'disabled'; ?>>
                            Verify & Configure Database <i class="bi bi-arrow-right-short ms-1"></i>
                        </button>
                    </form>

                <?php elseif ($step === 2): ?>
                    <form method="POST" action="install.php?step=2">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-gear-wide-connected text-primary me-2"></i>Brand Details</h6>
                        
                        <div class="mb-3">
                            <label for="site_name" class="form-label">Site Name</label>
                            <input type="text" class="form-control" id="site_name" name="site_name" value="Travel & Visa Agency" required>
                        </div>

                        <h6 class="fw-bold text-dark mt-4 mb-3"><i class="bi bi-person-badge text-primary me-2"></i>Primary Administrator Account</h6>

                        <div class="mb-3">
                            <label for="admin_username" class="form-label">Admin Username</label>
                            <input type="text" class="form-control" id="admin_username" name="admin_username" value="admin" required>
                        </div>

                        <div class="mb-3">
                            <label for="admin_email" class="form-label">Admin Email Address</label>
                            <input type="email" class="form-control" id="admin_email" name="admin_email" value="admin@travelagency.com" required>
                        </div>

                        <div class="mb-4">
                            <label for="admin_pass" class="form-label">Admin Password</label>
                            <input type="password" class="form-control" id="admin_pass" name="admin_pass" value="Admin@123" required>
                        </div>

                        <div class="mb-4">
                            <label for="license_key" class="form-label">License Key</label>
                            <input type="text" class="form-control" id="license_key" name="license_key" placeholder="XXXX-XXXX-XXXX-XXXX" required>
                            <div class="form-text small mt-1">Enter the key generated from the License Manager Portal.</div>
                        </div>

                        <button type="submit" class="btn btn-action w-100 py-3 mt-3">
                            Build Database & Seed Files <i class="bi bi-check-circle-fill ms-2"></i>
                        </button>
                    </form>

                <?php elseif ($step === 3): ?>
                    <div class="text-center py-4">
                        <div class="text-success mb-4">
                            <i class="bi bi-check-circle-fill" style="font-size: 5rem; color: #16a34a;"></i>
                        </div>
                        <h3 class="fw-bold text-dark">Installation Complete!</h3>
                        <p class="text-muted px-lg-4 mt-2">
                            The Travel & Visa Agency system is ready to use.
                        </p>

                        <div class="alert alert-danger text-start d-flex align-items-start mt-4 p-3 border-danger-subtle bg-danger-subtle text-danger">
                            <i class="bi bi-exclamation-triangle-fill fs-4 me-3 mt-1"></i>
                            <div>
                                <span class="fw-bold d-block">Action Required:</span>
                                <span class="small">Please delete the file <code class="bg-white px-1 text-danger">install.php</code> from your project root directory immediately.</span>
                            </div>
                        </div>

                        <div class="mt-4 text-start">
                            <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-shield-lock-fill text-primary me-2"></i>Seeded Account Details:</h6>
                            
                            <div class="login-card-item">
                                <span class="badge bg-primary mb-2">System Administrator</span>
                                <div class="small"><strong>Username:</strong> <code><?php echo htmlspecialchars($_SESSION['install_admin_username'] ?? 'admin'); ?></code></div>
                                <div class="small"><strong>Email:</strong> <code><?php echo htmlspecialchars($_SESSION['install_admin_email'] ?? 'admin@travelagency.com'); ?></code></div>
                                <div class="small"><strong>Password:</strong> <code><?php echo htmlspecialchars($_SESSION['install_admin_pass'] ?? 'Admin@123'); ?></code></div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <a href="<?php echo htmlspecialchars($detected_base_url); ?>" class="btn btn-action w-100 py-3">
                                Go to Homepage <i class="bi bi-arrow-right-short ms-1"></i>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
