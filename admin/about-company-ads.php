<?php
/**
 * Admin Panel - About Company Advertisements Manager
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$alert_msg = '';
$alert_type = 'success';
$action = isset($_GET['action']) ? clean($_GET['action']) : '';
$ad_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$csrf_token = generate_csrf_token();

// --------------------------------------------------
// 1. DELETE ACTION
// --------------------------------------------------
if ($action === 'delete' && $ad_id > 0) {
    $submitted_csrf = isset($_GET['csrf']) ? clean($_GET['csrf']) : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security check failed. Action blocked.';
        $alert_type = 'danger';
    } else {
        try {
            // Delete media file from server if it is a local path
            $img_stmt = $pdo->prepare("SELECT media_path FROM about_ads WHERE id = ?");
            $img_stmt->execute([$ad_id]);
            $media_path = $img_stmt->fetchColumn();
            if (!empty($media_path) && strpos($media_path, 'http') !== 0 && file_exists(__DIR__ . '/../' . $media_path)) {
                unlink(__DIR__ . '/../' . $media_path);
            }

            $del_stmt = $pdo->prepare("DELETE FROM about_ads WHERE id = ?");
            $del_stmt->execute([$ad_id]);
            $alert_msg = 'About Company advertisement deleted successfully.';
            $action = ''; 
        } catch (PDOException $e) {
            error_log("Failed to delete about ad: " . $e->getMessage());
            $alert_msg = 'Database error deleting advertisement.';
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
        $description = trim($_POST['description']);
        $layout = $_POST['layout'];
        $media_type = $_POST['media_type'];
        $button_text = trim($_POST['button_text']);
        $button_url = trim($_POST['button_url']);
        $order_index = intval($_POST['order_index']);

        // Handle File Upload (Image or Video)
        $media_path = '';
        if (isset($_FILES['company_media']) && $_FILES['company_media']['error'] === UPLOAD_ERR_OK) {
            // If editing, delete previous media first
            if ($action === 'edit' && $ad_id > 0) {
                $old_img_stmt = $pdo->prepare("SELECT media_path FROM about_ads WHERE id = ?");
                $old_img_stmt->execute([$ad_id]);
                $old_media = $old_img_stmt->fetchColumn();
                if (!empty($old_media) && strpos($old_media, 'http') !== 0 && file_exists(__DIR__ . '/../' . $old_media)) {
                    unlink(__DIR__ . '/../' . $old_media);
                }
            }
            
            // Accept images and video files up to 100MB
            $upload_res = upload_file($_FILES['company_media'], 'uploads/about_ads', ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'webm', 'ogg'], 104857600);
            if ($upload_res['status']) {
                $media_path = $upload_res['filename'];
            } else {
                $alert_msg = 'Media upload failed: ' . $upload_res['message'];
                $alert_type = 'danger';
            }
        }

        // Proceed if no errors
        if ($alert_type !== 'danger') {
            try {
                if ($action === 'add') {
                    $stmt = $pdo->prepare("INSERT INTO about_ads (media_path, media_type, title, description, layout, button_text, button_url, order_index) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([!empty($media_path) ? $media_path : null, $media_type, $title, $description, $layout, $button_text, $button_url, $order_index]);
                    $alert_msg = 'About Company advertisement added successfully!';
                    $action = ''; 
                } else { // EDIT
                    $remove_media = isset($_POST['remove_media']) && $_POST['remove_media'] == '1';
                    if ($remove_media) {
                        // Delete previous media file
                        $old_img_stmt = $pdo->prepare("SELECT media_path FROM about_ads WHERE id = ?");
                        $old_img_stmt->execute([$ad_id]);
                        $old_media = $old_img_stmt->fetchColumn();
                        if (!empty($old_media) && strpos($old_media, 'http') !== 0 && file_exists(__DIR__ . '/../' . $old_media)) {
                            unlink(__DIR__ . '/../' . $old_media);
                        }
                        $stmt = $pdo->prepare("UPDATE about_ads SET media_path = NULL, media_type = ?, title = ?, description = ?, layout = ?, button_text = ?, button_url = ?, order_index = ? WHERE id = ?");
                        $stmt->execute([$media_type, $title, $description, $layout, $button_text, $button_url, $order_index, $ad_id]);
                    } elseif (!empty($media_path)) {
                        $stmt = $pdo->prepare("UPDATE about_ads SET media_path = ?, media_type = ?, title = ?, description = ?, layout = ?, button_text = ?, button_url = ?, order_index = ? WHERE id = ?");
                        $stmt->execute([$media_path, $media_type, $title, $description, $layout, $button_text, $button_url, $order_index, $ad_id]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE about_ads SET media_type = ?, title = ?, description = ?, layout = ?, button_text = ?, button_url = ?, order_index = ? WHERE id = ?");
                        $stmt->execute([$media_type, $title, $description, $layout, $button_text, $button_url, $order_index, $ad_id]);
                    }
                    $alert_msg = 'About Company advertisement updated successfully!';
                    $action = ''; 
                }
            } catch (PDOException $e) {
                error_log("Failed to save about advertisement CRUD: " . $e->getMessage());
                $alert_msg = 'Database error saving advertisement details.';
                $alert_type = 'danger';
            }
        }
    }
}

// --------------------------------------------------
// 3. FETCH RECORD FOR EDIT
// --------------------------------------------------
$ad_record = [];
if ($action === 'edit' && $ad_id > 0) {
    try {
        $a_stmt = $pdo->prepare("SELECT * FROM about_ads WHERE id = ?");
        $a_stmt->execute([$ad_id]);
        $ad_record = $a_stmt->fetch();
        if (!$ad_record) {
            $alert_msg = 'Requested advertisement not found.';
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
$ads_list = [];
if (empty($action)) {
    try {
        $stmt = $pdo->query("SELECT * FROM about_ads ORDER BY order_index ASC");
        $ads_list = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed to list about advertisements: " . $e->getMessage());
    }
}

$admin_page = 'about-company-ads'; // Highlighted page state in menu
$page_header = $action === 'add' ? 'Add About Company Ad' : ($action === 'edit' ? 'Edit About Company Ad' : 'About Company Ads');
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
            <h5 class="fw-bold m-0"><?php echo $action === 'add' ? 'Create New Ad / Promotion' : 'Modify Ad Details'; ?></h5>
            <a href="about-company-ads.php" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to List</a>
        </div>
        
        <form action="about-company-ads.php?action=<?php echo $action; ?><?php echo $action === 'edit' ? '&id=' . $ad_id : ''; ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="row">
                <!-- Title -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="title">Advertisement Title</label>
                        <input type="text" class="form-control form-control-custom" id="title" name="title" placeholder="e.g. Your Trusted Gateway to the World" value="<?php echo $action === 'edit' ? clean($ad_record['title']) : ''; ?>">
                    </div>
                </div>
                
                <!-- Display Order -->
                <div class="col-md-3 mb-3">
                    <div class="form-group-custom">
                        <label for="order_index">Order (Index) *</label>
                        <input type="number" class="form-control form-control-custom" id="order_index" name="order_index" value="<?php echo $action === 'edit' ? $ad_record['order_index'] : '0'; ?>" required>
                    </div>
                </div>

                <!-- Layout Selection -->
                <div class="col-md-3 mb-3">
                    <div class="form-group-custom">
                        <label for="layout">Layout Align *</label>
                        <select class="form-select form-control-custom" id="layout" name="layout" required>
                            <option value="text_left" <?php echo ($action === 'edit' && $ad_record['layout'] === 'text_left') ? 'selected' : ''; ?>>Text on Left, Media Right</option>
                            <option value="text_right" <?php echo (!isset($ad_record['layout']) || ($action === 'edit' && $ad_record['layout'] === 'text_right')) ? 'selected' : ''; ?>>Text on Right, Media Left</option>
                            <option value="full_width" <?php echo ($action === 'edit' && $ad_record['layout'] === 'full_width') ? 'selected' : ''; ?>>Full Width / Text Overlay</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <div class="form-group-custom">
                    <label for="description">Information Text / Description</label>
                    <textarea class="form-control form-control-custom" id="description" name="description" rows="4" placeholder="Briefly describe the promotional campaign details..."><?php echo $action === 'edit' ? clean($ad_record['description']) : ''; ?></textarea>
                </div>
            </div>

            <div class="row">
                <!-- Button Text -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="button_text">Action Button Text</label>
                        <input type="text" class="form-control form-control-custom" id="button_text" name="button_text" placeholder="e.g. Learn More About Us (Leave blank to hide)" value="<?php echo $action === 'edit' ? clean($ad_record['button_text']) : ''; ?>">
                    </div>
                </div>
                <!-- Button URL -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="button_url">Action Button URL</label>
                        <input type="text" class="form-control form-control-custom" id="button_url" name="button_url" placeholder="e.g. about.php or contact.php" value="<?php echo $action === 'edit' ? clean($ad_record['button_url']) : ''; ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Media Type Selection -->
                <div class="col-md-4 mb-3">
                    <div class="form-group-custom">
                        <label for="media_type">Media Type *</label>
                        <select class="form-select form-control-custom" id="media_type" name="media_type" required>
                            <option value="image" <?php echo (!isset($ad_record['media_type']) || ($action === 'edit' && $ad_record['media_type'] === 'image')) ? 'selected' : ''; ?>>Photo/Image</option>
                            <option value="video" <?php echo ($action === 'edit' && $ad_record['media_type'] === 'video') ? 'selected' : ''; ?>>Video (.mp4/.webm)</option>
                        </select>
                    </div>
                </div>

                <!-- Media Upload File -->
                <div class="col-md-8 mb-4">
                    <label for="company_media" class="form-label small fw-semibold text-muted">Upload Photo or Video file (Optional)</label>
                    <input class="form-control form-control-custom image-preview-trigger" type="file" id="company_media" name="company_media" accept=".png,.jpg,.jpeg,.webp,.gif,.mp4,.webm,.ogg" data-preview-id="ad-preview-media">
                    <div class="mt-3">
                        <?php if ($action === 'edit' && !empty($ad_record['media_path'])): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="remove_media" id="remove_media" value="1">
                                <label class="form-check-label text-danger fw-semibold small" for="remove_media">
                                    Remove existing media (make this advertisement text-only)
                                </label>
                            </div>
                            <?php 
                            $preview_media = (strpos($ad_record['media_path'], 'http') === 0) ? $ad_record['media_path'] : BASE_URL . clean($ad_record['media_path']); 
                            ?>
                            <?php if ($ad_record['media_type'] === 'video'): ?>
                                <video id="ad-preview-media" src="<?php echo $preview_media; ?>" class="img-thumbnail" style="max-height: 200px; width: 100%; object-fit: cover;" controls></video>
                            <?php else: ?>
                                <img id="ad-preview-media" src="<?php echo $preview_media; ?>" class="img-thumbnail" style="max-height: 200px; width: 100%; object-fit: cover;" alt="Preview image">
                            <?php endif; ?>
                        <?php else: ?>
                            <img id="ad-preview-media" class="img-thumbnail d-none" style="max-height: 200px; width: 100%; object-fit: cover;" alt="Preview image">
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary-custom py-3 text-white"><i class="bi bi-save-fill me-2"></i>Save Advertisement</button>
            </div>
        </form>
    </div>

<!-- ==================================================
     LISTING LAYOUT
     ================================================== -->
<?php else: ?>
    <!-- Top toolbar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted small m-0">Create and display promotional advertisements about the company that appear on the homepage <strong>before the VISA destinations section</strong>.</p>
        <a href="about-company-ads.php?action=add" class="btn btn-primary-custom py-2 text-white"><i class="bi bi-plus-circle me-2"></i>Add Advertisement</a>
    </div>

    <!-- Listing Grid -->
    <div class="row g-4">
        <?php if (!empty($ads_list)): ?>
            <?php foreach ($ads_list as $ad): ?>
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border border-light" style="border-radius: 12px; overflow: hidden;">
                        <div style="height: 220px; position: relative; background: #000;">
                            <?php 
                            $card_media = (strpos($ad['media_path'], 'http') === 0) ? $ad['media_path'] : BASE_URL . clean($ad['media_path']); 
                            ?>
                            <?php if ($ad['media_type'] === 'video'): ?>
                                <video src="<?php echo $card_media; ?>" class="w-100 h-100" style="object-fit: cover; opacity: 0.8;" controls muted></video>
                            <?php else: ?>
                                <img src="<?php echo $card_media; ?>" class="w-100 h-100" style="object-fit: cover; opacity: 0.8;" alt="">
                            <?php endif; ?>
                            <span class="badge bg-dark position-absolute top-0 start-0 m-3">Order: <?php echo $ad['order_index']; ?></span>
                            <span class="badge bg-primary position-absolute top-0 end-0 m-3">Layout: <?php echo ucwords(str_replace('_', ' ', $ad['layout'])); ?></span>
                        </div>
                        <div class="card-body p-3">
                            <h5 class="fw-bold fs-6 mb-2 text-dark"><?php echo clean($ad['title']); ?></h5>
                            <p class="text-muted small mb-3" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;"><?php echo nl2br(clean($ad['description'])); ?></p>
                            
                            <?php if (!empty($ad['button_text'])): ?>
                                <code class="d-block small mb-3">Button: "<?php echo clean($ad['button_text']); ?>" -> <?php echo clean($ad['button_url']); ?></code>
                            <?php endif; ?>
                            
                            <div class="d-flex justify-content-between pt-2 border-top">
                                <a href="about-company-ads.php?action=edit&id=<?php echo $ad['id']; ?>" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i> Edit</a>
                                <a href="about-company-ads.php?action=delete&id=<?php echo $ad['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this advertisement?');"><i class="bi bi-trash"></i> Delete</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-info-circle display-3 mb-3 d-block"></i>
                <h5>No advertisements added yet.</h5>
                <p>Click 'Add Advertisement' above to post your first company about ad.</p>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
