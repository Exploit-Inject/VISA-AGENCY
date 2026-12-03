<?php
/**
 * Admin Panel - Administrator Accounts Manager
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$alert_msg = '';
$alert_type = 'success';
$action = isset($_GET['action']) ? clean($_GET['action']) : '';
$admin_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$csrf_token = generate_csrf_token();

$current_user_id = $_SESSION['admin_id'];
$current_user_role = $_SESSION['admin_role'];

// --------------------------------------------------
// 1. DELETE ACTION (SuperAdmin only)
// --------------------------------------------------
if ($action === 'delete' && $admin_id > 0) {
    if ($current_user_role !== 'SuperAdmin') {
        $alert_msg = 'Permission denied. Only SuperAdmin can remove administrators.';
        $alert_type = 'danger';
        $action = '';
    } elseif ($admin_id === $current_user_id) {
        $alert_msg = 'Failed. You cannot delete your own logged in account.';
        $alert_type = 'danger';
        $action = '';
    } else {
        $submitted_csrf = isset($_GET['csrf']) ? clean($_GET['csrf']) : '';
        if (!verify_csrf_token($submitted_csrf)) {
            $alert_msg = 'Security check failed. Action blocked.';
            $alert_type = 'danger';
        } else {
            try {
                $del_stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
                $del_stmt->execute([$admin_id]);
                $alert_msg = 'Administrator account successfully deleted.';
                $action = ''; 
            } catch (PDOException $e) {
                error_log("Failed to delete admin account: " . $e->getMessage());
                $alert_msg = 'Database error deleting user accounts.';
                $alert_type = 'danger';
                $action = '';
            }
        }
    }
}

// --------------------------------------------------
// 2. ADD & EDIT PROCESS (POST REQUEST)
// --------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'add' || $action === 'edit')) {
    $submitted_csrf = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security token failed. Action blocked.';
        $alert_type = 'danger';
    } else {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = isset($_POST['role']) ? trim($_POST['role']) : 'Editor';
        $password = trim($_POST['password']);
        
        // Safety checks
        if ($action === 'edit' && $admin_id !== $current_user_id && $current_user_role !== 'SuperAdmin') {
            $alert_msg = 'Permission denied. You can only edit your own profile.';
            $alert_type = 'danger';
        } elseif (empty($username) || empty($email)) {
            $alert_msg = 'Please complete all required fields.';
            $alert_type = 'danger';
        } else {
            try {
                if ($action === 'add') {
                    if ($current_user_role !== 'SuperAdmin') {
                        $alert_msg = 'Only SuperAdmin users can create new accounts.';
                        $alert_type = 'danger';
                    } elseif (empty($password)) {
                        $alert_msg = 'Password is required for new accounts.';
                        $alert_type = 'danger';
                    } else {
                        // Check duplicates
                        $dup = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE username = ? OR email = ?");
                        $dup->execute([$username, $email]);
                        if ($dup->fetchColumn() > 0) {
                            $alert_msg = 'Username or email already assigned to another account.';
                            $alert_type = 'danger';
                        } else {
                            $hashed_pwd = password_hash($password, PASSWORD_BCRYPT);
                            $ins = $pdo->prepare("INSERT INTO admins (username, email, role, password, permissions) VALUES (?, ?, ?, ?, 'all')");
                            $ins->execute([$username, $email, $role, $hashed_pwd]);
                            $alert_msg = 'New administrator account created successfully!';
                            $action = '';
                        }
                    }
                } else { // EDIT
                    // Check duplicate username/email elsewhere
                    $dup = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE (username = ? OR email = ?) AND id != ?");
                    $dup->execute([$username, $email, $admin_id]);
                    if ($dup->fetchColumn() > 0) {
                        $alert_msg = 'Username or email already assigned to another account.';
                        $alert_type = 'danger';
                    } else {
                        // If updating role, ensure user is SuperAdmin
                        if ($role !== 'SuperAdmin' && $admin_id === $current_user_id && $current_user_role === 'SuperAdmin') {
                            // Don't demote yourself!
                            $role = 'SuperAdmin';
                        }
                        
                        if ($current_user_role !== 'SuperAdmin') {
                            // Non-SuperAdmin cannot change roles
                            $old_role_stmt = $pdo->prepare("SELECT role FROM admins WHERE id = ?");
                            $old_role_stmt->execute([$admin_id]);
                            $role = $old_role_stmt->fetchColumn();
                        }

                        if (!empty($password)) {
                            // Update with password
                            $hashed_pwd = password_hash($password, PASSWORD_BCRYPT);
                            $upd = $pdo->prepare("UPDATE admins SET username = ?, email = ?, role = ?, password = ? WHERE id = ?");
                            $upd->execute([$username, $email, $role, $hashed_pwd, $admin_id]);
                        } else {
                            // Update without password
                            $upd = $pdo->prepare("UPDATE admins SET username = ?, email = ?, role = ? WHERE id = ?");
                            $upd->execute([$username, $email, $role, $admin_id]);
                        }
                        
                        // Update session if editing self
                        if ($admin_id === $current_user_id) {
                            $_SESSION['admin_username'] = $username;
                            $_SESSION['admin_role'] = $role;
                        }

                        $alert_msg = 'Profile settings saved successfully!';
                        $action = '';
                    }
                }
            } catch (PDOException $e) {
                error_log("Failed to save admin user accounts CRUD: " . $e->getMessage());
                $alert_msg = 'Database error saving user record details.';
                $alert_type = 'danger';
            }
        }
    }
}

// --------------------------------------------------
// 3. FETCH INDIVIDUAL RECORD (FOR EDIT FORM)
// --------------------------------------------------
$user_record = [];
if ($action === 'edit' && $admin_id > 0) {
    if ($admin_id !== $current_user_id && $current_user_role !== 'SuperAdmin') {
        $alert_msg = 'Permission denied. Only SuperAdmin can modify other account nodes.';
        $alert_type = 'danger';
        $action = '';
    } else {
        try {
            $u_stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
            $u_stmt->execute([$admin_id]);
            $user_record = $u_stmt->fetch();
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
        }
    }
}

// --------------------------------------------------
// 4. FETCH LISTING DATA
// --------------------------------------------------
$admins_list = [];
if (empty($action)) {
    try {
        $stmt = $pdo->query("SELECT * FROM admins ORDER BY id ASC");
        $admins_list = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed to list admins: " . $e->getMessage());
    }
}

$admin_page = 'users';
$page_header = $action === 'add' ? 'Create Admin Account' : ($action === 'edit' ? 'Edit Admin Profile' : 'Administrators Directory');
require_once __DIR__ . '/includes/header.php';
?>

<!-- Alerts -->
<?php if (!empty($alert_msg)): ?>
    <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert" style="border-radius: 8px;">
        <i class="bi <?php echo $alert_type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2"></i>
        <?php echo $alert_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Form Add/Edit -->
<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0"><?php echo $action === 'add' ? 'Add New Account' : 'Edit Account Settings'; ?></h5>
            <a href="users.php" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Directory</a>
        </div>
        
        <form action="users.php?action=<?php echo $action; ?><?php echo $action === 'edit' ? '&id=' . $admin_id : ''; ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="row">
                <!-- Username -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="username">Username / Login ID *</label>
                        <input type="text" class="form-control form-control-custom" id="username" name="username" placeholder="e.g. jdoe" value="<?php echo $action === 'edit' ? clean($user_record['username']) : ''; ?>" required <?php echo ($action === 'edit' && $current_user_role !== 'SuperAdmin') ? 'readonly' : ''; ?>>
                    </div>
                </div>
                <!-- Email -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="email">Email Address *</label>
                        <input type="email" class="form-control form-control-custom" id="email" name="email" placeholder="jdoe@domain.com" value="<?php echo $action === 'edit' ? clean($user_record['email']) : ''; ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Role -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="role">Role Permission Level</label>
                        <select name="role" id="role" class="form-select form-control-custom" <?php echo $current_user_role !== 'SuperAdmin' ? 'disabled' : ''; ?>>
                            <option value="Admin" <?php echo ($action === 'edit' && $user_record['role'] === 'Admin') ? 'selected' : ''; ?>>Admin Editor</option>
                            <option value="SuperAdmin" <?php echo ($action === 'edit' && $user_record['role'] === 'SuperAdmin') ? 'selected' : ''; ?>>SuperAdmin Director</option>
                        </select>
                        <?php if ($current_user_role !== 'SuperAdmin'): ?>
                            <div class="form-text small text-muted">Only SuperAdmin can modify role access.</div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Password -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="password">Password <?php echo $action === 'edit' ? '(Leave empty to keep unchanged)' : '*'; ?></label>
                        <input type="password" class="form-control form-control-custom" id="password" name="password" placeholder="Enter secure password" <?php echo $action === 'add' ? 'required' : ''; ?>>
                    </div>
                </div>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary-custom py-2 text-white"><i class="bi bi-save-fill me-2"></i>Save Account Settings</button>
            </div>
        </form>
    </div>

<!-- Listing Table -->
<?php else: ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted small m-0">Review administrator profile logs, update roles, and audit security credentials.</p>
        <?php if ($current_user_role === 'SuperAdmin'): ?>
            <a href="users.php?action=add" class="btn btn-primary-custom py-2 text-white"><i class="bi bi-person-plus me-2"></i>Add Administrator</a>
        <?php endif; ?>
    </div>

    <div class="admin-table-card">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email Address</th>
                        <th>Role Permission</th>
                        <th>Created Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($admins_list)): ?>
                        <?php foreach ($admins_list as $user): ?>
                            <tr>
                                <td><code>#<?php echo $user['id']; ?></code></td>
                                <td class="fw-bold text-dark"><?php echo clean($user['username']); ?></td>
                                <td><?php echo clean($user['email']); ?></td>
                                <td>
                                    <?php if ($user['role'] === 'SuperAdmin'): ?>
                                        <span class="badge bg-dark text-white px-3 py-1 rounded-pill">SuperAdmin</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark border px-3 py-1 rounded-pill">Editor</span>
                                    <?php endif; ?>
                                </td>
                                <td><i class="bi bi-calendar3 me-1"></i><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td class="text-end">
                                    <?php if ($user['id'] === $current_user_id || $current_user_role === 'SuperAdmin'): ?>
                                        <a href="users.php?action=edit&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-light border me-1"><i class="bi bi-pencil"></i> Edit</a>
                                    <?php endif; ?>
                                    
                                    <?php if ($current_user_role === 'SuperAdmin' && $user['id'] !== $current_user_id): ?>
                                        <a href="users.php?action=delete&id=<?php echo $user['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this administrator account?');"><i class="bi bi-trash"></i> Delete</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No accounts registered in database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
