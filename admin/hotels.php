<?php
/**
 * Admin Panel - Hotels CRUD Manager
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$alert_msg = '';
$alert_type = 'success';
$action = isset($_GET['action']) ? clean($_GET['action']) : '';
$hotel_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$csrf_token = generate_csrf_token();

// --------------------------------------------------
// 1. DELETE ACTION
// --------------------------------------------------
if ($action === 'delete' && $hotel_id > 0) {
    // Basic verification token validation on delete to prevent CSRF via link click
    $submitted_csrf = isset($_GET['csrf']) ? clean($_GET['csrf']) : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security check failed. Delete action blocked.';
        $alert_type = 'danger';
    } else {
        try {
            // Delete featured image file
            $img_stmt = $pdo->prepare("SELECT featured_image FROM hotels WHERE id = ?");
            $img_stmt->execute([$hotel_id]);
            $feat_img = $img_stmt->fetchColumn();
            if (!empty($feat_img) && strpos($feat_img, 'http') !== 0 && file_exists(__DIR__ . '/../' . $feat_img)) {
                unlink(__DIR__ . '/../' . $feat_img);
            }

            $del_stmt = $pdo->prepare("DELETE FROM hotels WHERE id = ?");
            $del_stmt->execute([$hotel_id]);
            $alert_msg = 'Hotel successfully deleted.';
            $action = ''; // Redirect to listing
        } catch (PDOException $e) {
            error_log("Failed to delete hotel: " . $e->getMessage());
            $alert_msg = 'Failed to delete hotel. It may be linked to active customer requests.';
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
        $hotel_name = trim($_POST['hotel_name']);
        $location = trim($_POST['location']);
        $rating = floatval($_POST['rating']);
        $price = floatval($_POST['price']);
        $status = trim($_POST['status']);

        // Check required fields
        if (empty($hotel_name) || empty($location) || $price <= 0 || $rating < 0 || $rating > 5) {
            $alert_msg = 'Please complete all required fields correctly (Rating must be between 0 and 5).';
            $alert_type = 'danger';
        } else {
            // Handle Featured Image Upload
            $featured_image_path = '';
            
            // Check if user is using an external image URL instead of upload
            $external_img_url = trim($_POST['external_img_url']);
            if (!empty($external_img_url)) {
                $featured_image_path = $external_img_url;
            } elseif (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                // If editing, delete previous image first
                if ($action === 'edit' && $hotel_id > 0) {
                    $old_img_stmt = $pdo->prepare("SELECT featured_image FROM hotels WHERE id = ?");
                    $old_img_stmt->execute([$hotel_id]);
                    $old_img = $old_img_stmt->fetchColumn();
                    if (!empty($old_img) && strpos($old_img, 'http') !== 0 && file_exists(__DIR__ . '/../' . $old_img)) {
                        unlink(__DIR__ . '/../' . $old_img);
                    }
                }
                
                $upload_res = upload_file($_FILES['featured_image'], 'uploads/hotels', ['jpg', 'jpeg', 'png'], 52428800); // Limit 50MB
                if ($upload_res['status']) {
                    $featured_image_path = $upload_res['filename'];
                } else {
                    $alert_msg = 'Image upload failed: ' . $upload_res['message'];
                    $alert_type = 'danger';
                }
            }

            // Proceed if no errors
            if ($alert_type !== 'danger') {
                try {
                    if ($action === 'add') {
                        $ins_sql = "INSERT INTO hotels (hotel_name, location, rating, price, featured_image, status) VALUES (?, ?, ?, ?, ?, ?)";
                        $stmt = $pdo->prepare($ins_sql);
                        $stmt->execute([$hotel_name, $location, $rating, $price, $featured_image_path, $status]);
                        $alert_msg = 'Hotel created successfully!';
                    } else { // EDIT
                        if (!empty($featured_image_path)) {
                            // Update with new image
                            $upd_sql = "UPDATE hotels SET hotel_name = ?, location = ?, rating = ?, price = ?, featured_image = ?, status = ? WHERE id = ?";
                            $stmt = $pdo->prepare($upd_sql);
                            $stmt->execute([$hotel_name, $location, $rating, $price, $featured_image_path, $status, $hotel_id]);
                        } else {
                            // Update without changing image
                            $upd_sql = "UPDATE hotels SET hotel_name = ?, location = ?, rating = ?, price = ?, status = ? WHERE id = ?";
                            $stmt = $pdo->prepare($upd_sql);
                            $stmt->execute([$hotel_name, $location, $rating, $price, $status, $hotel_id]);
                        }
                        $alert_msg = 'Hotel updated successfully!';
                    }

                    $action = ''; // return to list
                } catch (PDOException $e) {
                    error_log("Failed to save hotel packages CRUD: " . $e->getMessage());
                    $alert_msg = 'Database error occurred. Failed to save hotel.';
                    $alert_type = 'danger';
                }
            }
        }
    }
}

// --------------------------------------------------
// 4. FETCH INDIVIDUAL RECORD (FOR EDIT FORM)
// --------------------------------------------------
$hotel_record = [];
if ($action === 'edit' && $hotel_id > 0) {
    try {
        $h_stmt = $pdo->prepare("SELECT * FROM hotels WHERE id = ?");
        $h_stmt->execute([$hotel_id]);
        $hotel_record = $h_stmt->fetch();
        if (!$hotel_record) {
            $alert_msg = 'Requested hotel record not found.';
            $alert_type = 'danger';
            $action = '';
        }
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
    }
}

// --------------------------------------------------
// 5. FETCH LISTING DATA
// --------------------------------------------------
$hotels_list = [];
if (empty($action)) {
    try {
        $stmt = $pdo->query("SELECT * FROM hotels ORDER BY id DESC");
        $hotels_list = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed to list hotels: " . $e->getMessage());
    }
}

$admin_page = 'hotels';
$page_header = $action === 'add' ? 'Add Hotel Package' : ($action === 'edit' ? 'Edit Hotel Package' : 'Hotel Packages Manager');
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
            <h5 class="fw-bold m-0"><?php echo $action === 'add' ? 'Create New Hotel Package' : 'Modify Hotel Details'; ?></h5>
            <a href="hotels.php" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to List</a>
        </div>
        
        <form action="hotels.php?action=<?php echo $action; ?><?php echo $action === 'edit' ? '&id=' . $hotel_id : ''; ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="row">
                <!-- Hotel Name -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="hotel_name">Hotel Name *</label>
                        <input type="text" class="form-control form-control-custom" id="hotel_name" name="hotel_name" placeholder="e.g. Marina Bay Sands" value="<?php echo $action === 'edit' ? clean($hotel_record['hotel_name']) : ''; ?>" required>
                    </div>
                </div>
                <!-- Location -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="location">Location *</label>
                        <input type="text" class="form-control form-control-custom" id="location" name="location" placeholder="e.g. Bayfront Avenue, Singapore" value="<?php echo $action === 'edit' ? clean($hotel_record['location']) : ''; ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Rating -->
                <div class="col-md-4 mb-3">
                    <div class="form-group-custom">
                        <label for="rating">Rating (0.0 to 5.0) *</label>
                        <input type="number" step="0.1" min="0" max="5" class="form-control form-control-custom" id="rating" name="rating" placeholder="e.g. 4.9" value="<?php echo $action === 'edit' ? $hotel_record['rating'] : '5.0'; ?>" required>
                    </div>
                </div>
                <!-- Price -->
                <div class="col-md-4 mb-3">
                    <div class="form-group-custom">
                        <label for="price">Price Per Night ($) *</label>
                        <input type="number" step="0.01" class="form-control form-control-custom" id="price" name="price" placeholder="e.g. 299.00" value="<?php echo $action === 'edit' ? $hotel_record['price'] : ''; ?>" required>
                    </div>
                </div>
                <!-- Status -->
                <div class="col-md-4 mb-3">
                    <div class="form-group-custom">
                        <label for="status">Status *</label>
                        <select name="status" id="status" class="form-select form-control-custom" required>
                            <option value="Active" <?php echo ($action === 'edit' && $hotel_record['status'] === 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo ($action === 'edit' && $hotel_record['status'] === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Image Input (File Upload OR Image URL) -->
            <div class="mb-4">
                <label for="featured_image" class="form-label small fw-semibold text-muted">Upload Featured Image (PNG/JPG, max 50MB)</label>
                <input class="form-control form-control-custom image-preview-trigger" type="file" id="featured_image" name="featured_image" accept=".png,.jpg,.jpeg" data-preview-id="hotel-preview-img">
            </div>

            <div class="mb-4">
                <label for="external_img_url" class="form-label small fw-semibold text-muted">Or External Image URL (e.g. Unsplash URL)</label>
                <input type="url" class="form-control form-control-custom" id="external_img_url" name="external_img_url" placeholder="https://images.unsplash.com/..." value="<?php echo ($action === 'edit' && strpos($hotel_record['featured_image'], 'http') === 0) ? clean($hotel_record['featured_image']) : ''; ?>">
                <div class="form-text text-muted small">If you provide both, the external URL takes priority.</div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold text-muted d-block">Current Image Preview</label>
                <div class="mt-2">
                    <?php if ($action === 'edit' && !empty($hotel_record['featured_image'])): ?>
                        <?php 
                        $img_src = (strpos($hotel_record['featured_image'], 'http') === 0) ? $hotel_record['featured_image'] : BASE_URL . clean($hotel_record['featured_image']);
                        ?>
                        <img id="hotel-preview-img" src="<?php echo $img_src; ?>" class="img-thumbnail" style="max-height: 200px;" alt="Preview image" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=100&q=80';">
                    <?php else: ?>
                        <img id="hotel-preview-img" class="img-thumbnail d-none" style="max-height: 200px;" alt="Preview image" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=100&q=80';">
                    <?php endif; ?>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary-custom py-3 text-white"><i class="bi bi-save-fill me-2"></i>Save Hotel Package</button>
            </div>
        </form>
    </div>

<!-- ==================================================
     LISTING LAYOUT
     ================================================== -->
<?php else: ?>
    <!-- Top toolbar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted small m-0">Setup dynamic hotel accommodations, nightly rates, location descriptors, ratings, and image headers.</p>
        <a href="hotels.php?action=add" class="btn btn-primary-custom py-2 text-white"><i class="bi bi-plus-circle me-2"></i>Create Hotel Package</a>
    </div>

    <!-- Listing Table -->
    <div class="admin-table-card">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Hotel Details</th>
                        <th>Location</th>
                        <th>Rating</th>
                        <th>Price Per Night</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($hotels_list)): ?>
                        <?php foreach ($hotels_list as $h): ?>
                            <tr>
                                <!-- Hotel -->
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="width: 60px; height: 40px; overflow: hidden; border-radius: 4px;" class="me-3 border">
                                            <?php if (!empty($h['featured_image'])): ?>
                                                <?php 
                                                $img_src = (strpos($h['featured_image'], 'http') === 0) ? $h['featured_image'] : BASE_URL . clean($h['featured_image']);
                                                ?>
                                                <img src="<?php echo $img_src; ?>" style="width:100%; height:100%; object-fit: cover;" alt="" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=100&q=80';">
                                            <?php else: ?>
                                                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=100&q=80" style="width:100%; height:100%; object-fit: cover;" alt="" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=100&q=80';">
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <span class="fw-bold text-dark"><?php echo clean($h['hotel_name']); ?></span>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Location -->
                                <td><i class="bi bi-geo-alt me-1"></i><?php echo clean($h['location']); ?></td>
                                
                                <!-- Rating -->
                                <td class="fw-semibold text-warning"><i class="bi bi-star-fill me-1"></i><?php echo number_format($h['rating'], 1); ?></td>
                                
                                <!-- Price -->
                                <td class="fw-bold text-primary-color">$<?php echo number_format($h['price'], 2); ?></td>
                                
                                <!-- Status -->
                                <td>
                                    <?php if ($h['status'] === 'Active'): ?>
                                        <span class="badge bg-success text-white px-2 py-1 rounded-pill">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary text-white px-2 py-1 rounded-pill">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Actions -->
                                <td class="text-end">
                                    <a href="hotels.php?action=edit&id=<?php echo $h['id']; ?>" class="btn btn-sm btn-light border me-1"><i class="bi bi-pencil"></i> Edit</a>
                                    <a href="hotels.php?action=delete&id=<?php echo $h['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this hotel package?');"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No hotel packages configured. Click 'Create Hotel Package' to add one.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
