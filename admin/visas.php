<?php
/**
 * Admin Panel - VISA Packages CRUD Manager
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

// Auto-create visa_gallery table if it doesn't exist to ensure database robustness
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `visa_gallery` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `visa_id` INT NOT NULL,
          `image_path` VARCHAR(255) NOT NULL,
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          CONSTRAINT `fk_visa_gallery_visa_id` FOREIGN KEY (`visa_id`) REFERENCES `visas` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
} catch (PDOException $e) {
    error_log("Failed to auto-create visa_gallery table: " . $e->getMessage());
}

$alert_msg = '';
$alert_type = 'success';
$action = isset($_GET['action']) ? clean($_GET['action']) : '';
$visa_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$csrf_token = generate_csrf_token();

// --------------------------------------------------
// 1. DELETE ACTION
// --------------------------------------------------
if ($action === 'delete' && $visa_id > 0) {
    // Basic verification token validation on delete to prevent CSRF via link click
    $submitted_csrf = isset($_GET['csrf']) ? clean($_GET['csrf']) : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security check failed. Delete action blocked.';
        $alert_type = 'danger';
    } else {
        try {
            // Delete gallery images from disk first
            $gal_img_stmt = $pdo->prepare("SELECT image_path FROM visa_gallery WHERE visa_id = ?");
            $gal_img_stmt->execute([$visa_id]);
            $gal_imgs = $gal_img_stmt->fetchAll(PDO::FETCH_COLUMN);
            foreach ($gal_imgs as $gal_img) {
                if (!empty($gal_img) && file_exists(__DIR__ . '/../' . $gal_img)) {
                    unlink(__DIR__ . '/../' . $gal_img);
                }
            }

            // Delete featured image file
            $img_stmt = $pdo->prepare("SELECT featured_image FROM visas WHERE id = ?");
            $img_stmt->execute([$visa_id]);
            $feat_img = $img_stmt->fetchColumn();
            if (!empty($feat_img) && file_exists(__DIR__ . '/../' . $feat_img)) {
                unlink(__DIR__ . '/../' . $feat_img);
            }

            $del_stmt = $pdo->prepare("DELETE FROM visas WHERE id = ?");
            $del_stmt->execute([$visa_id]);
            $alert_msg = 'VISA package successfully deleted.';
            $action = ''; // Redirect to listing
        } catch (PDOException $e) {
            error_log("Failed to delete visa: " . $e->getMessage());
            $alert_msg = 'Failed to delete package. It may be linked to active customer requests.';
            $alert_type = 'danger';
            $action = '';
        }
    }
}

// --------------------------------------------------
// 1.5 DELETE GALLERY IMAGE ACTION
// --------------------------------------------------
if ($action === 'delete_gallery_image' && $visa_id > 0) {
    $image_id = isset($_GET['image_id']) ? intval($_GET['image_id']) : 0;
    $submitted_csrf = isset($_GET['csrf']) ? clean($_GET['csrf']) : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security check failed. Delete action blocked.';
        $alert_type = 'danger';
    } elseif ($image_id > 0) {
        try {
            $img_stmt = $pdo->prepare("SELECT image_path FROM visa_gallery WHERE id = ? AND visa_id = ?");
            $img_stmt->execute([$image_id, $visa_id]);
            $img_path = $img_stmt->fetchColumn();
            if (!empty($img_path) && file_exists(__DIR__ . '/../' . $img_path)) {
                unlink(__DIR__ . '/../' . $img_path);
            }
            
            $del_stmt = $pdo->prepare("DELETE FROM visa_gallery WHERE id = ? AND visa_id = ?");
            $del_stmt->execute([$image_id, $visa_id]);
            
            $alert_msg = 'Gallery image successfully deleted.';
            $alert_type = 'success';
        } catch (PDOException $e) {
            error_log("Failed to delete gallery image: " . $e->getMessage());
            $alert_msg = 'Failed to delete gallery image.';
            $alert_type = 'danger';
        }
    }
    $action = 'edit';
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
        $country_name = trim($_POST['country_name']);
        $country_code = trim($_POST['country_code']);
        $visa_type = trim($_POST['visa_type']);
        $price = floatval($_POST['price']);
        $processing_time = trim($_POST['processing_time']);
        $requirements = trim($_POST['requirements']);
        $documents = trim($_POST['documents']);
        $fees = trim($_POST['fees']);
        $status = trim($_POST['status']);

        // Check required fields
        if (empty($country_name) || empty($country_code) || empty($visa_type) || $price <= 0) {
            $alert_msg = 'Please complete all required fields (Country, Code, Type, Price).';
            $alert_type = 'danger';
        } else {
            // Handle Featured Image Upload
            $featured_image_path = '';
            if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                // If editing, delete previous image first
                if ($action === 'edit' && $visa_id > 0) {
                    $old_img_stmt = $pdo->prepare("SELECT featured_image FROM visas WHERE id = ?");
                    $old_img_stmt->execute([$visa_id]);
                    $old_img = $old_img_stmt->fetchColumn();
                    if (!empty($old_img) && file_exists(__DIR__ . '/../' . $old_img)) {
                        unlink(__DIR__ . '/../' . $old_img);
                    }
                }
                
                $upload_res = upload_file($_FILES['featured_image'], 'uploads/visas', ['jpg', 'jpeg', 'png'], 52428800); // Limit 50MB for banners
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
                        $ins_sql = "INSERT INTO visas (country_name, country_code, visa_type, price, requirements, processing_time, documents, fees, featured_image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                        $stmt = $pdo->prepare($ins_sql);
                        $stmt->execute([$country_name, $country_code, $visa_type, $price, $requirements, $processing_time, $documents, $fees, $featured_image_path, $status]);
                        $target_visa_id = $pdo->lastInsertId();
                        $alert_msg = 'VISA Package created successfully!';
                    } else { // EDIT
                        $target_visa_id = $visa_id;
                        if (!empty($featured_image_path)) {
                            // Update with new image
                            $upd_sql = "UPDATE visas SET country_name = ?, country_code = ?, visa_type = ?, price = ?, requirements = ?, processing_time = ?, documents = ?, fees = ?, featured_image = ?, status = ? WHERE id = ?";
                            $stmt = $pdo->prepare($upd_sql);
                            $stmt->execute([$country_name, $country_code, $visa_type, $price, $requirements, $processing_time, $documents, $fees, $featured_image_path, $status, $visa_id]);
                        } else {
                            // Update without changing image
                            $upd_sql = "UPDATE visas SET country_name = ?, country_code = ?, visa_type = ?, price = ?, requirements = ?, processing_time = ?, documents = ?, fees = ?, status = ? WHERE id = ?";
                            $stmt = $pdo->prepare($upd_sql);
                            $stmt->execute([$country_name, $country_code, $visa_type, $price, $requirements, $processing_time, $documents, $fees, $status, $visa_id]);
                        }
                        $alert_msg = 'VISA Package updated successfully!';
                    }

                    // Handle Gallery Images Upload (for both Add and Edit)
                    if (isset($_FILES['gallery_images']) && !empty($_FILES['gallery_images']['name'][0])) {
                        $gallery_files = $_FILES['gallery_images'];
                        $file_count = count($gallery_files['name']);
                        $uploaded_count = 0;
                        for ($i = 0; $i < $file_count; $i++) {
                            if ($gallery_files['error'][$i] === UPLOAD_ERR_OK) {
                                $file_to_upload = [
                                    'name' => $gallery_files['name'][$i],
                                    'type' => $gallery_files['type'][$i],
                                    'tmp_name' => $gallery_files['tmp_name'][$i],
                                    'error' => $gallery_files['error'][$i],
                                    'size' => $gallery_files['size'][$i]
                                ];
                                
                                $upload_res = upload_file($file_to_upload, 'uploads/visas', ['jpg', 'jpeg', 'png'], 52428800);
                                if ($upload_res['status']) {
                                    $image_path = $upload_res['filename'];
                                    $gal_stmt = $pdo->prepare("INSERT INTO visa_gallery (visa_id, image_path) VALUES (?, ?)");
                                    $gal_stmt->execute([$target_visa_id, $image_path]);
                                    $uploaded_count++;
                                } else {
                                    $alert_msg .= ' Gallery upload failed: ' . $upload_res['message'];
                                    $alert_type = 'warning';
                                }
                            }
                        }
                        if ($uploaded_count > 0) {
                            $alert_msg .= " Also uploaded $uploaded_count gallery photo(s).";
                        }
                    }

                    $action = ''; // return to list
                } catch (PDOException $e) {
                    error_log("Failed to save visa packages CRUD: " . $e->getMessage());
                    $alert_msg = 'Database error occurred. Failed to save package.';
                    $alert_type = 'danger';
                }
            }
        }
    }
}

// --------------------------------------------------
// 4. FETCH INDIVIDUAL VISA RECORD (FOR EDIT FORM)
// --------------------------------------------------
$visa_record = [];
$gallery_images = [];
if ($action === 'edit' && $visa_id > 0) {
    try {
        $v_stmt = $pdo->prepare("SELECT * FROM visas WHERE id = ?");
        $v_stmt->execute([$visa_id]);
        $visa_record = $v_stmt->fetch();
        if (!$visa_record) {
            $alert_msg = 'Requested VISA package record not found.';
            $alert_type = 'danger';
            $action = '';
        } else {
            // Fetch gallery images
            $gallery_stmt = $pdo->prepare("SELECT * FROM visa_gallery WHERE visa_id = ? ORDER BY id ASC");
            $gallery_stmt->execute([$visa_id]);
            $gallery_images = $gallery_stmt->fetchAll();
        }
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
    }
}

// --------------------------------------------------
// 5. FETCH LISTING DATA
// --------------------------------------------------
$visas_list = [];
if (empty($action)) {
    try {
        $stmt = $pdo->query("SELECT * FROM visas ORDER BY country_name ASC");
        $visas_list = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed to list visas: " . $e->getMessage());
    }
}

$admin_page = 'visas';
$page_header = $action === 'add' ? 'Add VISA Package' : ($action === 'edit' ? 'Edit VISA Package' : 'VISA Packages Manager');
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
            <h5 class="fw-bold m-0"><?php echo $action === 'add' ? 'Create New Package' : 'Modify Package Details'; ?></h5>
            <a href="visas.php" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to List</a>
        </div>
        
        <form action="visas.php?action=<?php echo $action; ?><?php echo $action === 'edit' ? '&id=' . $visa_id : ''; ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="row">
                <!-- Country Name -->
                <div class="col-md-5 mb-3">
                    <div class="form-group-custom">
                        <label for="country_name">Country Name *</label>
                        <input type="text" class="form-control form-control-custom" id="country_name" name="country_name" placeholder="e.g. United Kingdom" value="<?php echo $action === 'edit' ? clean($visa_record['country_name']) : ''; ?>" required>
                    </div>
                </div>
                <!-- Country Code -->
                <div class="col-md-2 mb-3">
                    <div class="form-group-custom">
                        <label for="country_code">Code (ISO) *</label>
                        <input type="text" class="form-control form-control-custom" id="country_code" name="country_code" placeholder="e.g. GB" value="<?php echo $action === 'edit' ? clean($visa_record['country_code']) : ''; ?>" required maxlength="5">
                    </div>
                </div>
                <!-- VISA Type -->
                <div class="col-md-3 mb-3">
                    <div class="form-group-custom">
                        <label for="visa_type">VISA Type *</label>
                        <select name="visa_type" id="visa_type" class="form-select form-control-custom" required>
                            <option value="Tourist" <?php echo ($action === 'edit' && $visa_record['visa_type'] === 'Tourist') ? 'selected' : ''; ?>>Tourist VISA</option>
                            <option value="Student" <?php echo ($action === 'edit' && $visa_record['visa_type'] === 'Student') ? 'selected' : ''; ?>>Student VISA</option>
                            <option value="Work" <?php echo ($action === 'edit' && $visa_record['visa_type'] === 'Work') ? 'selected' : ''; ?>>Work Permit</option>
                            <option value="Umrah" <?php echo ($action === 'edit' && $visa_record['visa_type'] === 'Umrah') ? 'selected' : ''; ?>>Umrah VISA</option>
                        </select>
                    </div>
                </div>
                <!-- Starting Price -->
                <div class="col-md-2 mb-3">
                    <div class="form-group-custom">
                        <label for="price">Starting Price ($) *</label>
                        <input type="number" step="0.01" class="form-control form-control-custom" id="price" name="price" placeholder="e.g. 200.00" value="<?php echo $action === 'edit' ? $visa_record['price'] : ''; ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Processing Time -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="processing_time">Processing Time *</label>
                        <input type="text" class="form-control form-control-custom" id="processing_time" name="processing_time" placeholder="e.g. 10-15 Working Days" value="<?php echo $action === 'edit' ? clean($visa_record['processing_time']) : ''; ?>" required>
                    </div>
                </div>
                <!-- Status -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="status">Status *</label>
                        <select name="status" id="status" class="form-select form-control-custom" required>
                            <option value="Active" <?php echo ($action === 'edit' && $visa_record['status'] === 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo ($action === 'edit' && $visa_record['status'] === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Requirements Overview -->
            <div class="form-group-custom mb-3">
                <label for="requirements">Requirements Overview (General Details) *</label>
                <textarea class="form-control form-control-custom" id="requirements" name="requirements" rows="4" placeholder="Describe the criteria, interview process, and details..." required><?php echo $action === 'edit' ? clean($visa_record['requirements']) : ''; ?></textarea>
            </div>

            <!-- Documents checklist -->
            <div class="form-group-custom mb-3">
                <label for="documents">Documents Required Checklist (Comma-separated values) *</label>
                <textarea class="form-control form-control-custom" id="documents" name="documents" rows="3" placeholder="e.g. Valid Passport, Bank statement (6 months), Digital photo, Invitation letter" required><?php echo $action === 'edit' ? clean($visa_record['documents']) : ''; ?></textarea>
                <div class="form-text text-muted small">Separate each check item with a comma. It will render automatically as bullet points.</div>
            </div>

            <!-- Embassy & Agency Fees -->
            <div class="form-group-custom mb-3">
                <label for="fees">Embassy & Agency Fees Details *</label>
                <textarea class="form-control form-control-custom" id="fees" name="fees" rows="3" placeholder="Embassy Fee: $100, Service Fee: $80 (No hidden costs)" required><?php echo $action === 'edit' ? clean($visa_record['fees']) : ''; ?></textarea>
            </div>

            <!-- Featured Image Upload -->
            <div class="mb-4">
                <label for="featured_image" class="form-label small fw-semibold text-muted">Featured Image Banner (PNG/JPG, max 50MB) *</label>
                <input class="form-control form-control-custom image-preview-trigger" type="file" id="featured_image" name="featured_image" accept=".png,.jpg,.jpeg" data-preview-id="visa-preview-img" <?php echo $action === 'add' ? 'required' : ''; ?>>
                <div class="mt-3">
                    <?php if ($action === 'edit' && !empty($visa_record['featured_image'])): ?>
                        <img id="visa-preview-img" src="<?php echo BASE_URL . clean($visa_record['featured_image']); ?>" class="img-thumbnail" style="max-height: 180px;" alt="Preview image">
                    <?php else: ?>
                        <img id="visa-preview-img" class="img-thumbnail d-none" style="max-height: 180px;" alt="Preview image">
                    <?php endif; ?>
                </div>
            </div>

            <!-- Multiple Gallery Images Upload -->
            <div class="mb-4">
                <label for="gallery_images" class="form-label small fw-semibold text-muted">Additional Gallery Photos (PNG/JPG, max 50MB per file, select multiple)</label>
                <input class="form-control form-control-custom" type="file" id="gallery_images" name="gallery_images[]" accept=".png,.jpg,.jpeg" multiple>
                <div class="form-text text-muted small">You can upload multiple files at once. They will be displayed on the VISA details page.</div>
            </div>

            <!-- Existing Gallery Preview (Only in Edit mode) -->
            <?php if ($action === 'edit' && !empty($gallery_images)): ?>
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-muted d-block">Existing Gallery Photos</label>
                    <div class="row g-3">
                        <?php foreach ($gallery_images as $img): ?>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="card h-100 border p-2 text-center" style="border-radius: 8px;">
                                    <img src="<?php echo BASE_URL . clean($img['image_path']); ?>" class="img-thumbnail mb-2" style="height: 120px; object-fit: cover;" alt="Gallery photo">
                                    <a href="visas.php?action=delete_gallery_image&id=<?php echo $visa_id; ?>&image_id=<?php echo $img['id']; ?>&csrf=<?php echo $csrf_token; ?>" 
                                       class="btn btn-sm btn-outline-danger w-100" 
                                       onclick="return confirm('Are you sure you want to delete this gallery photo?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Submit Button -->
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary-custom py-3 text-white"><i class="bi bi-save-fill me-2"></i>Save VISA Package</button>
            </div>
        </form>
    </div>

<!-- ==================================================
     LISTING LAYOUT
     ================================================== -->
<?php else: ?>
    <!-- Top toolbar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted small m-0">Setup dynamic VISA countries, price benchmarks, checklist criteria, and image headers.</p>
        <a href="visas.php?action=add" class="btn btn-primary-custom py-2 text-white"><i class="bi bi-plus-circle me-2"></i>Create VISA Package</a>
    </div>

    <!-- Listing Table -->
    <div class="admin-table-card">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Country</th>
                        <th>VISA Type</th>
                        <th>Starting Price</th>
                        <th>Processing Duration</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($visas_list)): ?>
                        <?php foreach ($visas_list as $v): ?>
                            <tr>
                                <!-- Country -->
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="width: 50px; height: 35px; overflow: hidden; border-radius: 4px;" class="me-3 border">
                                            <?php if (!empty($v['featured_image']) && file_exists(__DIR__ . '/../' . $v['featured_image'])): ?>
                                                <img src="<?php echo BASE_URL . clean($v['featured_image']); ?>" style="width:100%; height:100%; object-fit: cover;" alt="">
                                            <?php else: ?>
                                                <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=100&q=80" style="width:100%; height:100%; object-fit: cover;" alt="">
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <span class="fw-bold text-dark"><?php echo clean($v['country_name']); ?></span>
                                            <span class="badge bg-light text-dark border ms-2"><?php echo clean($v['country_code']); ?></span>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Visa Type -->
                                <td class="fw-semibold"><?php echo clean($v['visa_type']); ?></td>
                                
                                <!-- Starting Price -->
                                <td class="fw-bold text-primary-color">$<?php echo number_format($v['price'], 2); ?></td>
                                
                                <!-- Processing -->
                                <td><i class="bi bi-clock me-1"></i><?php echo clean($v['processing_time']); ?></td>
                                
                                <!-- Status -->
                                <td>
                                    <?php if ($v['status'] === 'Active'): ?>
                                        <span class="badge bg-success text-white px-2 py-1 rounded-pill">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary text-white px-2 py-1 rounded-pill">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Actions -->
                                <td class="text-end">
                                    <a href="visas.php?action=edit&id=<?php echo $v['id']; ?>" class="btn btn-sm btn-light border me-1"><i class="bi bi-pencil"></i> Edit</a>
                                    <a href="visas.php?action=delete&id=<?php echo $v['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this visa package? All records will be removed.');"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No visa packages are configured. Click 'Create VISA Package' to add one.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
