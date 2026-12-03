<?php
/**
 * Admin Panel - Website Configuration Settings Panel
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$alert_msg = '';
$alert_type = 'success';
$csrf_token = generate_csrf_token();

// --------------------------------------------------
// UPDATE SETTINGS (POST REQUEST)
// --------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted_csrf = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security check failed. Settings not updated.';
        $alert_type = 'danger';
    } else {
        // Collect text inputs
        $text_settings = [
            'site_name' => $_POST['site_name'] ?? '',
            'site_description' => $_POST['site_description'] ?? '',
            'google_analytics' => $_POST['google_analytics'] ?? '',
            'social_facebook' => $_POST['social_facebook'] ?? '',
            'social_twitter' => $_POST['social_twitter'] ?? '',
            'social_instagram' => $_POST['social_instagram'] ?? '',
            'social_linkedin' => $_POST['social_linkedin'] ?? '',
            'contact_address' => $_POST['contact_address'] ?? '',
            'contact_phone' => $_POST['contact_phone'] ?? '',
            'contact_email' => $_POST['contact_email'] ?? '',
            'whatsapp_number' => $_POST['whatsapp_number'] ?? '',
            'footer_text' => $_POST['footer_text'] ?? '',
            'hotline_phone' => $_POST['hotline_phone'] ?? '',
            'custom_phone_label' => $_POST['custom_phone_label'] ?? '',
            'custom_phone_number' => $_POST['custom_phone_number'] ?? '',
            'footer_about_text' => $_POST['footer_about_text'] ?? ''
        ];

        try {
            $pdo->beginTransaction();

            // Loop and update/insert text settings
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            foreach ($text_settings as $key => $val) {
                $val_clean = trim($val);
                $stmt->execute([$key, $val_clean, $val_clean]);
            }

            // Handle Logo Image Upload
            if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] === UPLOAD_ERR_OK) {
                // Fetch previous logo first to delete it
                $old_logo = get_setting('logo_url');
                if (!empty($old_logo) && file_exists(__DIR__ . '/../' . $old_logo)) {
                    unlink(__DIR__ . '/../' . $old_logo);
                }

                $upload_logo = upload_file($_FILES['site_logo'], 'uploads/settings', ['jpg', 'jpeg', 'png'], 52428800); // max 50MB
                if ($upload_logo['status']) {
                    $stmt->execute(['logo_url', $upload_logo['filename'], $upload_logo['filename']]);
                } else {
                    $alert_msg .= 'Logo upload failed: ' . $upload_logo['message'] . '. ';
                    $alert_type = 'danger';
                }
            }

            // Handle Favicon Image Upload
            if (isset($_FILES['site_favicon']) && $_FILES['site_favicon']['error'] === UPLOAD_ERR_OK) {
                $old_fav = get_setting('favicon_url');
                if (!empty($old_fav) && file_exists(__DIR__ . '/../' . $old_fav)) {
                    unlink(__DIR__ . '/../' . $old_fav);
                }

                // Favicon allows ico as well as png
                $upload_fav = upload_file($_FILES['site_favicon'], 'uploads/settings', ['png', 'jpg', 'jpeg'], 52428800); // max 50MB
                if ($upload_fav['status']) {
                    $stmt->execute(['favicon_url', $upload_fav['filename'], $upload_fav['filename']]);
                } else {
                    $alert_msg .= 'Favicon upload failed: ' . $upload_fav['message'] . '. ';
                    $alert_type = 'danger';
                }
            }

            if ($alert_type !== 'danger') {
                $pdo->commit();
                $alert_msg = 'Website configurations successfully saved!';
            } else {
                $pdo->rollBack();
            }

        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Failed to update website configurations: " . $e->getMessage());
            $alert_msg = 'Database error occurred. Failed to save configuration logs.';
            $alert_type = 'danger';
        }
    }
}

// Fetch current configurations
$config = get_settings();

$admin_page = 'settings';
$page_header = 'Website Settings';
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

<!-- Tabs Navigation for Settings categorization -->
<div class="card border-0 bg-white p-4" style="border-radius: 12px; border: 1px solid var(--admin-card-border) !important;">
    <ul class="nav nav-tabs mb-4" id="settingsTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo-pane" type="button" role="tab" aria-controls="seo-pane" aria-selected="true">SEO & Analytics</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact-pane" type="button" role="tab" aria-controls="contact-pane" aria-selected="false">Contact & WhatsApp</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="social-tab" data-bs-toggle="tab" data-bs-target="#social-pane" type="button" role="tab" aria-controls="social-pane" aria-selected="false">Social Networks</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="identity-tab" data-bs-toggle="tab" data-bs-target="#identity-pane" type="button" role="tab" aria-controls="identity-pane" aria-selected="false">Logo & Identity</button>
        </li>
    </ul>

    <form action="settings.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        
        <div class="tab-content" id="settingsTabContent">
            <!-- 1. SEO & Analytics Pane -->
            <div class="tab-pane fade show active" id="seo-pane" role="tabpanel" aria-labelledby="seo-tab">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group-custom">
                            <label for="site_name">Site Name Title *</label>
                            <input type="text" class="form-control form-control-custom" id="site_name" name="site_name" value="<?php echo isset($config['site_name']) ? clean($config['site_name']) : ''; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group-custom">
                            <label for="google_analytics">Google Analytics Tracking ID (G-XXXXXXX)</label>
                            <input type="text" class="form-control form-control-custom" id="google_analytics" name="google_analytics" value="<?php echo isset($config['google_analytics']) ? clean($config['google_analytics']) : ''; ?>">
                        </div>
                    </div>
                </div>
                
                <div class="form-group-custom mb-3">
                    <label for="site_description">Default SEO Meta Description *</label>
                    <textarea class="form-control form-control-custom" id="site_description" name="site_description" rows="3" required><?php echo isset($config['site_description']) ? clean($config['site_description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group-custom mb-3">
                    <label for="footer_about_text">Footer About Us Description *</label>
                    <textarea class="form-control form-control-custom" id="footer_about_text" name="footer_about_text" rows="3" required><?php echo isset($config['footer_about_text']) ? clean($config['footer_about_text']) : ''; ?></textarea>
                </div>
                
                <div class="form-group-custom mb-3">
                    <label for="footer_text">Copyright Text *</label>
                    <input type="text" class="form-control form-control-custom" id="footer_text" name="footer_text" value="<?php echo isset($config['footer_text']) ? clean($config['footer_text']) : ''; ?>" required>
                </div>
            </div>

            <!-- 2. Contact Info & WhatsApp Pane -->
            <div class="tab-pane fade" id="contact-pane" role="tabpanel" aria-labelledby="contact-tab">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group-custom">
                            <label for="contact_phone">Contact Phone *</label>
                            <input type="text" class="form-control form-control-custom" id="contact_phone" name="contact_phone" value="<?php echo isset($config['contact_phone']) ? clean($config['contact_phone']) : ''; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group-custom">
                            <label for="contact_email">Contact Email Address *</label>
                            <input type="email" class="form-control form-control-custom" id="contact_email" name="contact_email" value="<?php echo isset($config['contact_email']) ? clean($config['contact_email']) : ''; ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group-custom">
                            <label for="whatsapp_number">WhatsApp Dispatch Number (Digits only, include Country Code) *</label>
                            <input type="text" class="form-control form-control-custom" id="whatsapp_number" name="whatsapp_number" placeholder="e.g. 8801712345678" value="<?php echo isset($config['whatsapp_number']) ? clean($config['whatsapp_number']) : ''; ?>" required>
                            <div class="form-text small text-muted">Submit requests directly to this number without '+' or leading zeros.</div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group-custom">
                            <label for="contact_address">Office Headquarters Address *</label>
                            <input type="text" class="form-control form-control-custom" id="contact_address" name="contact_address" value="<?php echo isset($config['contact_address']) ? clean($config['contact_address']) : ''; ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="form-group-custom">
                            <label for="hotline_phone">Hotline Phone Number</label>
                            <input type="text" class="form-control form-control-custom" id="hotline_phone" name="hotline_phone" value="<?php echo isset($config['hotline_phone']) ? clean($config['hotline_phone']) : ''; ?>">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group-custom">
                            <label for="custom_phone_label">Custom Phone Label (e.g. "For US Visa")</label>
                            <input type="text" class="form-control form-control-custom" id="custom_phone_label" name="custom_phone_label" value="<?php echo isset($config['custom_phone_label']) ? clean($config['custom_phone_label']) : ''; ?>">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group-custom">
                            <label for="custom_phone_number">Custom Phone Number</label>
                            <input type="text" class="form-control form-control-custom" id="custom_phone_number" name="custom_phone_number" value="<?php echo isset($config['custom_phone_number']) ? clean($config['custom_phone_number']) : ''; ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Social Media Links Pane -->
            <div class="tab-pane fade" id="social-pane" role="tabpanel" aria-labelledby="social-tab">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group-custom">
                            <label for="social_facebook">Facebook Page URL</label>
                            <input type="url" class="form-control form-control-custom" id="social_facebook" name="social_facebook" value="<?php echo isset($config['social_facebook']) ? clean($config['social_facebook']) : ''; ?>">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group-custom">
                            <label for="social_twitter">Twitter Page URL</label>
                            <input type="url" class="form-control form-control-custom" id="social_twitter" name="social_twitter" value="<?php echo isset($config['social_twitter']) ? clean($config['social_twitter']) : ''; ?>">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group-custom">
                            <label for="social_instagram">Instagram Page URL</label>
                            <input type="url" class="form-control form-control-custom" id="social_instagram" name="social_instagram" value="<?php echo isset($config['social_instagram']) ? clean($config['social_instagram']) : ''; ?>">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group-custom">
                            <label for="social_linkedin">LinkedIn Business URL</label>
                            <input type="url" class="form-control form-control-custom" id="social_linkedin" name="social_linkedin" value="<?php echo isset($config['social_linkedin']) ? clean($config['social_linkedin']) : ''; ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Logo & Identity Pane -->
            <div class="tab-pane fade" id="identity-pane" role="tabpanel" aria-labelledby="identity-tab">
                <div class="row align-items-center">
                    <div class="col-md-6 mb-4">
                        <label for="site_logo" class="form-label small fw-semibold text-muted">Upload Header Logo (PNG, transparent recommended, max 50MB)</label>
                        <input class="form-control form-control-custom image-preview-trigger" type="file" id="site_logo" name="site_logo" accept=".png,.jpg,.jpeg" data-preview-id="logo-preview-img">
                        <div class="mt-3 bg-light p-3 border rounded text-center">
                            <?php if (!empty($config['logo_url']) && file_exists(__DIR__ . '/../' . $config['logo_url'])): ?>
                                <img id="logo-preview-img" src="<?php echo BASE_URL . clean($config['logo_url']); ?>" style="max-height: 50px;" alt="Logo Preview">
                            <?php else: ?>
                                <img id="logo-preview-img" class="d-none" style="max-height: 50px;" alt="Logo Preview">
                                <span class="text-muted small">No custom logo configured. Displaying fallback text brand.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label for="site_favicon" class="form-label small fw-semibold text-muted">Upload Favicon (PNG/JPG square, max 50MB)</label>
                        <input class="form-control form-control-custom image-preview-trigger" type="file" id="site_favicon" name="site_favicon" accept=".png,.jpg,.jpeg" data-preview-id="fav-preview-img">
                        <div class="mt-3 bg-light p-3 border rounded text-center">
                            <?php if (!empty($config['favicon_url']) && file_exists(__DIR__ . '/../' . $config['favicon_url'])): ?>
                                <img id="fav-preview-img" src="<?php echo BASE_URL . clean($config['favicon_url']); ?>" style="max-height: 32px;" alt="Favicon Preview">
                            <?php else: ?>
                                <img id="fav-preview-img" class="d-none" style="max-height: 32px;" alt="Favicon Preview">
                                <span class="text-muted small">No custom favicon configured. Displaying fallback icon.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary-custom py-3 text-white"><i class="bi bi-save2-fill me-2"></i>Save Configuration Logs</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
