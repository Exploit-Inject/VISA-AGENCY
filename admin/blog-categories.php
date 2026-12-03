<?php
/**
 * Admin Panel - Blog Category CRUD Manager
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$alert_msg = '';
$alert_type = 'success';
$action = isset($_GET['action']) ? clean($_GET['action']) : '';
$cat_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$csrf_token = generate_csrf_token();

// --------------------------------------------------
// 1. DELETE ACTION
// --------------------------------------------------
if ($action === 'delete' && $cat_id > 0) {
    $submitted_csrf = isset($_GET['csrf']) ? clean($_GET['csrf']) : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security check failed. Delete action blocked.';
        $alert_type = 'danger';
    } else {
        try {
            $del_stmt = $pdo->prepare("DELETE FROM blog_categories WHERE id = ?");
            $del_stmt->execute([$cat_id]);
            $alert_msg = 'Category successfully deleted.';
            $action = ''; 
        } catch (PDOException $e) {
            error_log("Failed to delete category: " . $e->getMessage());
            $alert_msg = 'Failed to delete category. Ensure no blog posts are currently assigned to it.';
            $alert_type = 'danger';
            $action = '';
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
        $name = trim($_POST['name']);
        $slug = empty($_POST['slug']) ? slugify($name) : slugify($_POST['slug']);

        if (empty($name)) {
            $alert_msg = 'Category Name cannot be empty.';
            $alert_type = 'danger';
        } else {
            try {
                if ($action === 'add') {
                    // Check duplicate slug
                    $dup_stmt = $pdo->prepare("SELECT COUNT(*) FROM blog_categories WHERE slug = ?");
                    $dup_stmt->execute([$slug]);
                    if ($dup_stmt->fetchColumn() > 0) {
                        $alert_msg = 'Category slug already exists. Please choose a different name.';
                        $alert_type = 'danger';
                    } else {
                        $stmt = $pdo->prepare("INSERT INTO blog_categories (name, slug) VALUES (?, ?)");
                        $stmt->execute([$name, $slug]);
                        $alert_msg = 'Category created successfully!';
                        $action = ''; 
                    }
                } else { // EDIT
                    // Check duplicate slug elsewhere
                    $dup_stmt = $pdo->prepare("SELECT COUNT(*) FROM blog_categories WHERE slug = ? AND id != ?");
                    $dup_stmt->execute([$slug, $cat_id]);
                    if ($dup_stmt->fetchColumn() > 0) {
                        $alert_msg = 'Category slug already exists. Please choose a different name.';
                        $alert_type = 'danger';
                    } else {
                        $stmt = $pdo->prepare("UPDATE blog_categories SET name = ?, slug = ? WHERE id = ?");
                        $stmt->execute([$name, $slug, $cat_id]);
                        $alert_msg = 'Category updated successfully!';
                        $action = ''; 
                    }
                }
            } catch (PDOException $e) {
                error_log("Failed to save category CRUD: " . $e->getMessage());
                $alert_msg = 'Database error occurred. Failed to save category.';
                $alert_type = 'danger';
            }
        }
    }
}

// --------------------------------------------------
// 3. FETCH INDIVIDUAL RECORD (FOR EDIT FORM)
// --------------------------------------------------
$cat_record = [];
if ($action === 'edit' && $cat_id > 0) {
    try {
        $c_stmt = $pdo->prepare("SELECT * FROM blog_categories WHERE id = ?");
        $c_stmt->execute([$cat_id]);
        $cat_record = $c_stmt->fetch();
        if (!$cat_record) {
            $alert_msg = 'Category record not found.';
            $alert_type = 'danger';
            $action = '';
        }
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
    }
}

// --------------------------------------------------
// 4. FETCH LISTING DATA
// --------------------------------------------------
$categories_list = [];
if (empty($action)) {
    try {
        $stmt = $pdo->query("SELECT c.*, COUNT(b.id) as blog_count FROM blog_categories c LEFT JOIN blogs b ON b.category_id = c.id GROUP BY c.id ORDER BY c.name ASC");
        $categories_list = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed to list categories: " . $e->getMessage());
    }
}

$admin_page = 'blog-categories';
$page_header = $action === 'add' ? 'Create Category' : ($action === 'edit' ? 'Edit Category' : 'Blog Categories');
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
            <h5 class="fw-bold m-0"><?php echo $action === 'add' ? 'Create New Category' : 'Edit Category Details'; ?></h5>
            <a href="blog-categories.php" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to List</a>
        </div>
        
        <form action="blog-categories.php?action=<?php echo $action; ?><?php echo $action === 'edit' ? '&id=' . $cat_id : ''; ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="row">
                <!-- Name -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="blog-title">Category Name *</label>
                        <!-- ID 'blog-title' and 'blog-slug' triggers auto-slugify from admin.js -->
                        <input type="text" class="form-control form-control-custom" id="blog-title" name="name" placeholder="e.g. Flight Discounts" value="<?php echo $action === 'edit' ? clean($cat_record['name']) : ''; ?>" required>
                    </div>
                </div>
                <!-- Slug -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="blog-slug">Category Slug (URL path) *</label>
                        <input type="text" class="form-control form-control-custom" id="blog-slug" name="slug" placeholder="e.g. flight-discounts" value="<?php echo $action === 'edit' ? clean($cat_record['slug']) : ''; ?>" required>
                    </div>
                </div>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary-custom py-2 text-white"><i class="bi bi-save-fill me-2"></i>Save Category</button>
            </div>
        </form>
    </div>

<!-- Listing Table -->
<?php else: ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted small m-0">Define travel categories, guides, and tips folders mapping for content tags.</p>
        <a href="blog-categories.php?action=add" class="btn btn-primary-custom py-2 text-white"><i class="bi bi-plus-circle me-2"></i>Add Category</a>
    </div>

    <div class="admin-table-card">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Category Name</th>
                        <th>Category Slug</th>
                        <th>Associated Blogs Count</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories_list)): ?>
                        <?php foreach ($categories_list as $c): ?>
                            <tr>
                                <td class="fw-bold text-dark"><?php echo clean($c['name']); ?></td>
                                <td><code><?php echo clean($c['slug']); ?></code></td>
                                <td>
                                    <span class="badge bg-green text-dark rounded-pill px-3 py-1 font-medium"><?php echo $c['blog_count']; ?> post(s)</span>
                                </td>
                                <td class="text-end">
                                    <a href="blog-categories.php?action=edit&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-light border me-1"><i class="bi bi-pencil"></i> Edit</a>
                                    <a href="blog-categories.php?action=delete&id=<?php echo $c['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this category? Make sure no posts are linked.');"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">No categories created yet. Click 'Add Category' to get started.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
