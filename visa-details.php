<?php
/**
 * VISA Details & Application Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Get and validate VISA ID
$visa_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($visa_id <= 0) {
    header("Location: " . BASE_URL . "visa.php");
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM visas WHERE id = ? AND status = 'Active'");
    $stmt->execute([$visa_id]);
    $visa = $stmt->fetch();
} catch (PDOException $e) {
    error_log("Failed to fetch visa details: " . $e->getMessage());
    $visa = false;
}

$visa_gallery = [];
if ($visa) {
    try {
        $gal_stmt = $pdo->prepare("SELECT * FROM visa_gallery WHERE visa_id = ? ORDER BY id ASC");
        $gal_stmt->execute([$visa_id]);
        $visa_gallery = $gal_stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed to fetch visa gallery: " . $e->getMessage());
        $visa_gallery = [];
    }
}

if (!$visa) {
    // If visa ID not found, show a beautiful 404 block or redirect
    $page_title = "VISA Details Not Found";
    require_once __DIR__ . '/includes/header.php';
    echo '
    <section class="section-padding text-center">
        <div class="container py-5">
            <i class="bi bi-shield-slash text-danger display-1 mb-4"></i>
            <h2 class="fw-bold">VISA Program Not Found</h2>
            <p class="text-muted mb-4">The visa package you requested does not exist or has been temporarily deactivated.</p>
            <a href="' . BASE_URL . 'visa" class="btn btn-primary-custom px-4 py-2 text-white">Back to VISA Listing</a>
        </div>
    </section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Prepare custom titles for SEO
$page_title = clean($visa['country_name']) . " " . clean($visa['visa_type']) . " VISA";
$meta_description = substr(strip_tags($visa['requirements']), 0, 150);
$page_og_image = '';
if (!empty($visa['featured_image'])) {
    $page_og_image = (strpos($visa['featured_image'], 'http') === 0) ? $visa['featured_image'] : BASE_URL . clean($visa['featured_image']);
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner -->
<section class="py-8 sm:py-10 lg:py-12 bg-soft border-bottom">
    <div class="container px-3 sm:px-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>visa">VISA</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo clean($visa['country_name']); ?></li>
                    </ol>
                </nav>
                <span class="badge bg-green text-dark px-3 py-1 mb-2 rounded-pill fw-semibold text-uppercase tracking-wider"><?php echo clean($visa['visa_type']); ?> VISA</span>
                <h1 class="fw-bold text-2xl sm:text-4xl lg:text-5xl mb-0"><?php echo clean($visa['country_name']); ?> VISA Requirements</h1>
            </div>
            <div class="md:text-end shrink-0">
                <span class="d-block text-muted small">Package Starting From</span>
                <span class="fw-bold text-2xl sm:text-3xl text-primary-color">$<?php echo number_format($visa['price'], 2); ?></span>
            </div>
        </div>
    </div>
</section>

<!-- Details & Application Form Section -->
<section class="section-padding">
    <div class="container px-3 sm:px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            
            <!-- Left Column: Details & Requirements -->
            <div class="lg:col-span-7">
                
                <!-- Featured Image & Gallery -->
                <div class="mb-8">
                    <!-- Main Display Image -->
                    <div class="shadow-sm mb-3 rounded-2xl overflow-hidden h-[220px] sm:h-[320px] lg:h-[420px]">
                        <?php 
                        $main_img_url = 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=800&q=80';
                        if (!empty($visa['featured_image'])) {
                            if (strpos($visa['featured_image'], 'http') === 0) {
                                $main_img_url = $visa['featured_image'];
                            } elseif (file_exists(__DIR__ . '/' . $visa['featured_image'])) {
                                $main_img_url = BASE_URL . clean($visa['featured_image']);
                            }
                        }
                        ?>
                        <img id="visa-main-gallery-image" src="<?php echo $main_img_url; ?>" class="w-100 h-100 img-fluid" alt="<?php echo clean($visa['country_name']); ?> VISA" style="object-fit: cover; transition: opacity 0.2s ease-in-out;">
                    </div>
                    
                    <!-- Thumbnails row (only if gallery is not empty) -->
                    <?php if (!empty($visa_gallery)): ?>
                        <div class="d-flex gap-2 overflow-x-auto pb-2 visa-thumbnails-container" style="scrollbar-width: thin;">
                            <!-- Featured Image Thumbnail -->
                            <div class="visa-gallery-thumb active border border-2 border-primary" style="width: 80px; height: 60px; flex-shrink: 0; cursor: pointer; border-radius: 6px; overflow: hidden;" onclick="switchMainImage(this, '<?php echo $main_img_url; ?>')">
                                <img src="<?php echo $main_img_url; ?>" class="w-100 h-100" style="object-fit: cover;" alt="Thumbnail">
                            </div>
                            
                            <!-- Additional Gallery Thumbnails -->
                            <?php foreach ($visa_gallery as $gal_item): 
                                $gal_img_url = BASE_URL . clean($gal_item['image_path']);
                            ?>
                                <div class="visa-gallery-thumb border border-2 border-transparent" style="width: 80px; height: 60px; flex-shrink: 0; cursor: pointer; border-radius: 6px; overflow: hidden;" onclick="switchMainImage(this, '<?php echo $gal_img_url; ?>')">
                                    <img src="<?php echo $gal_img_url; ?>" class="w-100 h-100" style="object-fit: cover;" alt="Thumbnail">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <script>
                            function switchMainImage(element, newSrc) {
                                const mainImg = document.getElementById('visa-main-gallery-image');
                                if (mainImg && mainImg.src !== newSrc) {
                                    // Fade out
                                    mainImg.style.opacity = '0.3';
                                    setTimeout(() => {
                                        mainImg.src = newSrc;
                                        // Fade in
                                        mainImg.style.opacity = '1';
                                    }, 150);
                                    
                                    // Update active class on thumbnails
                                    document.querySelectorAll('.visa-gallery-thumb').forEach(thumb => {
                                        thumb.classList.remove('active', 'border-primary');
                                        thumb.classList.add('border-transparent');
                                    });
                                    element.classList.add('active', 'border-primary');
                                    element.classList.remove('border-transparent');
                                }
                            }
                        </script>
                    <?php endif; ?>
                </div>
                
                <!-- 1. Requirements Overview -->
                <div class="mb-5">
                    <h2 class="fw-bold mb-3 d-flex align-items-center fs-4">
                        <span class="text-primary-color me-2"><i class="bi bi-info-circle-fill"></i></span>Overview & Requirements
                    </h2>
                    <div class="p-4 bg-soft rounded-lg" style="border-radius: var(--border-radius-md); border: 1px solid var(--border-color);">
                        <p class="mb-0 lh-lg"><?php echo nl2br(clean($visa['requirements'])); ?></p>
                    </div>
                </div>

                <!-- 2. Processing Time -->
                <div class="mb-5">
                    <h2 class="fw-bold mb-3 d-flex align-items-center fs-4">
                        <span class="text-primary-color me-2"><i class="bi bi-stopwatch-fill"></i></span>Processing Duration
                    </h2>
                    <div class="p-4 bg-soft rounded-lg" style="border-radius: var(--border-radius-md); border: 1px solid var(--border-color);">
                        <p class="mb-0">Estimated standard time required: <strong><?php echo clean($visa['processing_time']); ?></strong></p>
                        <small class="text-muted d-block mt-2">* Note: Embassy queue wait times vary and are subject to sovereign consulate discretion.</small>
                    </div>
                </div>

                <!-- 3. Required Documents Checklist -->
                <div class="mb-5">
                    <h2 class="fw-bold mb-3 d-flex align-items-center fs-4">
                        <span class="text-primary-color me-2"><i class="bi bi-file-earmark-check-fill"></i></span>Documents Checklist
                    </h2>
                    <div class="p-4 bg-white rounded-lg border">
                        <ul class="list-group list-group-flush">
                            <?php 
                            $docs = explode(',', $visa['documents']);
                            foreach ($docs as $doc):
                                if (trim($doc) === '') continue;
                            ?>
                                <li class="list-group-item d-flex align-items-start px-0 border-0 mb-2">
                                    <span class="text-success me-3"><i class="bi bi-check-circle-fill" style="font-size: 1.15rem;"></i></span>
                                    <span class="lh-sm"><?php echo clean(trim($doc)); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- 4. Fees Structure -->
                <div class="mb-0">
                    <h2 class="fw-bold mb-3 d-flex align-items-center fs-4">
                        <span class="text-primary-color me-2"><i class="bi bi-cash-coin"></i></span>Visa Fees & Service Charges
                    </h2>
                    <div class="p-4 bg-soft rounded-lg" style="border-radius: var(--border-radius-md); border: 1px solid var(--border-color);">
                        <p class="mb-0 lh-base"><?php echo nl2br(clean($visa['fees'])); ?></p>
                    </div>
                </div>

            </div>

            <!-- Right Column: Application Form -->
            <div class="lg:col-span-5">
                <div class="sticky-sidebar">
                    <div class="card border-0 shadow-lg p-4 sm:p-6" style="border-radius: var(--border-radius-md); border: 1px solid var(--border-color) !important;">
                        <div class="card-body p-1 sm:p-2">
                            <h2 class="fw-bold mb-2 text-xl sm:text-2xl">Apply Online</h2>
                            <p class="text-muted small mb-4">Complete the fields below to initiate your visa file compilation. Our coordinator will contact you via WhatsApp.</p>
                            
                            <form id="visa-apply-form" enctype="multipart/form-data">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                <input type="hidden" name="visa_id" value="<?php echo $visa['id']; ?>">
                                <input type="hidden" name="country" value="<?php echo clean($visa['country_name']); ?>">

                                <!-- Full Name -->
                                <div class="form-group-custom mb-3">
                                    <label for="apply-name">Full Name (As in Passport) *</label>
                                    <input type="text" class="form-control form-control-custom w-full" id="apply-name" name="full_name" placeholder="John Doe" required>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                    <!-- Phone -->
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label for="apply-phone">Phone Number *</label>
                                            <input type="tel" class="form-control form-control-custom w-full" id="apply-phone" name="phone" placeholder="e.g. +88017..." required>
                                        </div>
                                    </div>
                                    <!-- Email -->
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label for="apply-email">Email Address *</label>
                                            <input type="email" class="form-control form-control-custom w-full" id="apply-email" name="email" placeholder="name@domain.com" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                    <!-- Passport Number -->
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label for="apply-passport">Passport Number *</label>
                                            <input type="text" class="form-control form-control-custom w-full" id="apply-passport" name="passport_number" placeholder="e.g. A01234567" required>
                                        </div>
                                    </div>
                                    <!-- Travel Date -->
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label for="apply-date">Expected Travel Date *</label>
                                            <input type="date" class="form-control form-control-custom w-full" id="apply-date" name="travel_date" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Passport Upload (PDF/JPG/PNG) -->
                                <div class="form-group-custom mb-3">
                                    <label for="apply-file">Upload Passport Scan (PDF/PNG/JPG, Max 50MB) *</label>
                                    <input type="file" class="form-control form-control-custom" id="apply-file" name="passport_file" accept=".pdf,.png,.jpg,.jpeg" required>
                                    <div class="form-text text-muted small"><i class="bi bi-lock me-1"></i>Your document will be encrypted and stored securely.</div>
                                </div>

                                <!-- Message -->
                                <div class="form-group-custom mb-4">
                                    <label for="apply-message">Additional Notes / Inquiry Message</label>
                                    <textarea class="form-control form-control-custom" id="apply-message" name="message" rows="3" placeholder="Tell us if you have any questions..."></textarea>
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary-custom py-3 text-white">
                                        <i class="bi bi-send-fill me-2"></i>Submit Application File
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
