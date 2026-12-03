<?php
/**
 * Admin Panel - Hero Banners Manager
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$alert_msg = '';
$alert_type = 'success';
$action = isset($_GET['action']) ? clean($_GET['action']) : '';
$banner_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$csrf_token = generate_csrf_token();

// --------------------------------------------------
// 1. DELETE ACTION
// --------------------------------------------------
if ($action === 'delete' && $banner_id > 0) {
    $submitted_csrf = isset($_GET['csrf']) ? clean($_GET['csrf']) : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security check failed. Action blocked.';
        $alert_type = 'danger';
    } else {
        try {
            // Delete image file from server
            $img_stmt = $pdo->prepare("SELECT image_path FROM banners WHERE id = ?");
            $img_stmt->execute([$banner_id]);
            $image_path = $img_stmt->fetchColumn();
            if (!empty($image_path) && file_exists(__DIR__ . '/../' . $image_path)) {
                unlink(__DIR__ . '/../' . $image_path);
            }

            $del_stmt = $pdo->prepare("DELETE FROM banners WHERE id = ?");
            $del_stmt->execute([$banner_id]);
            $alert_msg = 'Homepage banner deleted successfully.';
            $action = ''; 
        } catch (PDOException $e) {
            error_log("Failed to delete banner: " . $e->getMessage());
            $alert_msg = 'Database error deleting banner.';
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
        $alert_msg = 'Security token validation failed. Action blocked.';
        $alert_type = 'danger';
    } else {
        $title = trim($_POST['title']);
        $subtitle = trim($_POST['subtitle']);
        $link_url = trim($_POST['link_url']);
        $order_index = intval($_POST['order_index']);

        // Handle Image Upload
        $image_path = '';
        if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
            // If editing, delete previous image first
            if ($action === 'edit' && $banner_id > 0) {
                $old_img_stmt = $pdo->prepare("SELECT image_path FROM banners WHERE id = ?");
                $old_img_stmt->execute([$banner_id]);
                $old_img = $old_img_stmt->fetchColumn();
                if (!empty($old_img) && file_exists(__DIR__ . '/../' . $old_img)) {
                    unlink(__DIR__ . '/../' . $old_img);
                }
            }
            
            $upload_res = upload_file($_FILES['banner_image'], 'uploads/banners', ['jpg', 'jpeg', 'png'], 52428800); // max 50MB for high-res banners
            if ($upload_res['status']) {
                $image_path = $upload_res['filename'];
            } else {
                $alert_msg = 'Banner upload failed: ' . $upload_res['message'];
                $alert_type = 'danger';
            }
        }

        // Proceed if no errors
        if ($alert_type !== 'danger') {
            try {
                if ($action === 'add') {
                    if (empty($image_path)) {
                        $alert_msg = 'Please upload a background image for the banner.';
                        $alert_type = 'danger';
                    } else {
                        $stmt = $pdo->prepare("INSERT INTO banners (image_path, title, subtitle, link_url, order_index) VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$image_path, $title, $subtitle, $link_url, $order_index]);
                        $alert_msg = 'Banner added successfully!';
                        $action = ''; 
                    }
                } else { // EDIT
                    if (!empty($image_path)) {
                        $stmt = $pdo->prepare("UPDATE banners SET image_path = ?, title = ?, subtitle = ?, link_url = ?, order_index = ? WHERE id = ?");
                        $stmt->execute([$image_path, $title, $subtitle, $link_url, $order_index, $banner_id]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE banners SET title = ?, subtitle = ?, link_url = ?, order_index = ? WHERE id = ?");
                        $stmt->execute([$title, $subtitle, $link_url, $order_index, $banner_id]);
                    }
                    $alert_msg = 'Banner details updated successfully!';
                    $action = ''; 
                }
            } catch (PDOException $e) {
                error_log("Failed to save banner CRUD: " . $e->getMessage());
                $alert_msg = 'Database error saving banner.';
                $alert_type = 'danger';
            }
        }
    }
}

// --------------------------------------------------
// 3. FETCH RECORD FOR EDIT
// --------------------------------------------------
$banner_record = [];
if ($action === 'edit' && $banner_id > 0) {
    try {
        $b_stmt = $pdo->prepare("SELECT * FROM banners WHERE id = ?");
        $b_stmt->execute([$banner_id]);
        $banner_record = $b_stmt->fetch();
        if (!$banner_record) {
            $alert_msg = 'Requested banner record not found.';
            $alert_type = 'danger';
            $action = '';
        }
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
    }
}

// --------------------------------------------------
// 4. FETCH LISTING
// --------------------------------------------------
$banners_list = [];
if (empty($action)) {
    try {
        $stmt = $pdo->query("SELECT * FROM banners ORDER BY order_index ASC");
        $banners_list = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed to list banners: " . $e->getMessage());
    }
}

$admin_page = 'banners';
$page_header = $action === 'add' ? 'Add Hero Banner' : ($action === 'edit' ? 'Edit Hero Banner' : 'Home Hero Sliders');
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

<!-- ==================================================
     ADD OR EDIT FORM LAYOUT
     ================================================== -->
<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0"><?php echo $action === 'add' ? 'Create Hero Slide' : 'Modify Slide Details'; ?></h5>
            <a href="banners.php" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to List</a>
        </div>
        
        <form action="banners.php?action=<?php echo $action; ?><?php echo $action === 'edit' ? '&id=' . $banner_id : ''; ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="row">
                <!-- Title -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="title">Overlay Title *</label>
                        <input type="text" class="form-control form-control-custom" id="title" name="title" placeholder="e.g. Fly Seamlessly Worldwide" value="<?php echo $action === 'edit' ? clean($banner_record['title']) : ''; ?>" required>
                    </div>
                </div>
                <!-- Subtitle -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="subtitle">Overlay Subtitle / Tagline *</label>
                        <input type="text" class="form-control form-control-custom" id="subtitle" name="subtitle" placeholder="e.g. Hassle-free VISA Processing & Ticketing" value="<?php echo $action === 'edit' ? clean($banner_record['subtitle']) : ''; ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Link URL -->
                <div class="col-md-8 mb-3">
                    <div class="form-group-custom">
                        <label for="link_url">Button Action Link (URL path) *</label>
                        <input type="text" class="form-control form-control-custom" id="link_url" name="link_url" placeholder="e.g. visa.php or flight.php" value="<?php echo $action === 'edit' ? clean($banner_record['link_url']) : ''; ?>" required>
                    </div>
                </div>
                <!-- Order Index -->
                <div class="col-md-4 mb-3">
                    <div class="form-group-custom">
                        <label for="order_index">Slider Order (Index) *</label>
                        <input type="number" class="form-control form-control-custom" id="order_index" name="order_index" placeholder="e.g. 0, 1, 2" value="<?php echo $action === 'edit' ? $banner_record['order_index'] : '0'; ?>" required>
                    </div>
                </div>
            </div>

            <!-- Banner Background File -->
            <div class="mb-4">
                <label for="banner_image" class="form-label small fw-semibold text-muted">High-res Background Image (min 1600x800px, max 50MB) *</label>
                <input class="form-control form-control-custom image-preview-trigger" type="file" id="banner_image" name="banner_image" accept=".png,.jpg,.jpeg" data-preview-id="banner-preview-img" <?php echo $action === 'add' ? 'required' : ''; ?>>
                <div class="mt-3">
                    <?php if ($action === 'edit' && !empty($banner_record['image_path'])): ?>
                        <img id="banner-preview-img" src="<?php echo BASE_URL . clean($banner_record['image_path']); ?>" class="img-thumbnail" style="max-height: 200px; width: 100%; object-fit: cover;" alt="Preview image">
                    <?php else: ?>
                        <img id="banner-preview-img" class="img-thumbnail d-none" style="max-height: 200px; width: 100%; object-fit: cover;" alt="Preview image">
                    <?php endif; ?>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary-custom py-3 text-white"><i class="bi bi-save-fill me-2"></i>Save Banner Slide</button>
            </div>
        </form>
    </div>

<!-- ==================================================
     LISTING LAYOUT
     ================================================== -->
<?php else: ?>
    <!-- Top toolbar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted small m-0">Upload multiple banners, add text overlays, configure links, and adjust slides index orders.</p>
        <a href="banners.php?action=add" class="btn btn-primary-custom py-2 text-white"><i class="bi bi-plus-circle me-2"></i>Add Hero Banner</a>
    </div>

    <!-- Listing Grid -->
    <div class="row g-4">
        <?php if (!empty($banners_list)): ?>
            <?php foreach ($banners_list as $b): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border border-light" style="border-radius: 12px; overflow: hidden;">
                        <div style="height: 180px; position: relative;">
                            <img src="<?php echo BASE_URL . clean($b['image_path']); ?>" class="w-100 h-100" style="object-fit: cover;" alt="">
                            <span class="badge bg-dark position-absolute top-0 start-0 m-3">Order: <?php echo $b['order_index']; ?></span>
                        </div>
                        <div class="card-body p-3">
                            <h5 class="fw-bold fs-6 mb-1 text-dark"><?php echo clean($b['title']); ?></h5>
                            <p class="text-muted small mb-3"><?php echo clean($b['subtitle']); ?></p>
                            <code class="d-block small mb-3">Link: <?php echo clean($b['link_url']); ?></code>
                            
                            <div class="d-flex justify-content-between pt-2 border-top">
                                <a href="banners.php?action=edit&id=<?php echo $b['id']; ?>" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i> Edit</a>
                                <a href="banners.php?action=delete&id=<?php echo $b['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this banner?');"><i class="bi bi-trash"></i> Delete</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-images display-3 mb-3 d-block"></i>
                <h5>No banners uploaded yet.</h5>
                <p>Click 'Add Hero Banner' above to set up your homepage slider.</p>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
