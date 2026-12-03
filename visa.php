<?php
/**
 * VISA Destinations List Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
$page_title = "VISA Destinations";
$active_page = "visa";

require_once __DIR__ . '/includes/header.php';

// Fetch all active VISA offerings
try {
    $stmt = $pdo->query("SELECT * FROM visas WHERE status = 'Active' ORDER BY country_name ASC");
    $visas = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch visas: " . $e->getMessage());
    $visas = [];
}

// Check if search query exists from home search widget
$initial_search = isset($_GET['search']) ? trim($_GET['search']) : '';
$initial_type = isset($_GET['type']) ? trim($_GET['type']) : '';
?>

<!-- Header Banner -->
<section class="py-8 sm:py-12 lg:py-14 text-center bg-soft border-bottom">
    <div class="container px-3 sm:px-4 py-2">
        <span class="text-primary-color uppercase fw-bold small tracking-widest d-block mb-2">Voyage Clearances</span>
        <h1 class="fw-bold text-2xl sm:text-4xl lg:text-5xl mb-3">Explore VISA Destinations</h1>
        <p class="text-muted max-w-lg mx-auto mb-0 text-sm sm:text-base">Browse through our structured list of countries and visa types to find the ideal clearance requirements for your trip.</p>
    </div>
</section>

<!-- Main Filter & Listing Section -->
<section class="section-padding">
    <div class="container px-3 sm:px-4">
        
        <!-- Filter Form Widget -->
        <div class="card border-0 bg-soft p-4 sm:p-6 mb-8" style="border-radius: var(--border-radius-md); border: 1px solid var(--border-color) !important;">
            <form id="visa-filter-form" onsubmit="event.preventDefault();">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 lg:gap-4">
                    <div class="sm:col-span-2 lg:col-span-5">
                        <label for="filter-search" class="form-label small fw-semibold text-muted">Search Country</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="filter-search" class="form-control border-start-0 ps-0" placeholder="Type country name..." value="<?php echo clean($initial_search); ?>">
                        </div>
                    </div>
                    <div class="lg:col-span-3">
                        <label for="filter-type" class="form-label small fw-semibold text-muted">VISA Type</label>
                        <select id="filter-type" class="form-select w-full">
                            <option value="">All VISA Types</option>
                            <option value="Tourist" <?php echo $initial_type === 'Tourist' ? 'selected' : ''; ?>>Tourist VISA</option>
                            <option value="Student" <?php echo $initial_type === 'Student' ? 'selected' : ''; ?>>Student VISA</option>
                            <option value="Work" <?php echo $initial_type === 'Work' ? 'selected' : ''; ?>>Work Permit</option>
                            <option value="Umrah" <?php echo $initial_type === 'Umrah' ? 'selected' : ''; ?>>Umrah VISA</option>
                        </select>
                    </div>
                    <div class="lg:col-span-4">
                        <label for="filter-price" class="form-label small fw-semibold text-muted">Price Range</label>
                        <select id="filter-price" class="form-select w-full">
                            <option value="">Any Budget</option>
                            <option value="0-100">Under $100</option>
                            <option value="100-200">$100 - $200</option>
                            <option value="200-300">$200 - $300</option>
                            <option value="300-999999">$300 and above</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <!-- VISA Grid List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 lg:gap-6" id="visas-grid-container">
            <?php if (!empty($visas)): ?>
                <?php foreach ($visas as $visa): ?>
                    <div class="visa-item-card h-full" 
                         data-country="<?php echo clean($visa['country_name']); ?>" 
                         data-type="<?php echo clean($visa['visa_type']); ?>" 
                         data-price="<?php echo $visa['price']; ?>">
                        <div class="country-card flex flex-col">
                            <div class="country-card-img-wrapper">
                                <?php 
                                $visa_img = 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=600&q=80';
                                if (!empty($visa['featured_image'])) {
                                    if (strpos($visa['featured_image'], 'http') === 0) {
                                        $visa_img = $visa['featured_image'];
                                    } elseif (file_exists(__DIR__ . '/' . $visa['featured_image'])) {
                                        $visa_img = BASE_URL . clean($visa['featured_image']);
                                    }
                                }
                                ?>
                                <img src="<?php echo $visa_img; ?>" class="country-card-img" alt="<?php echo clean($visa['country_name']); ?>" width="360" height="220">
                                <span class="country-badge"><?php echo clean($visa['country_code']); ?></span>
                            </div>
                            <div class="country-card-content flex flex-col flex-grow p-4 sm:p-5 lg:p-6">
                                <span class="visa-type-tag"><?php echo clean($visa['visa_type']); ?></span>
                                <h2 class="country-card-title text-lg sm:text-xl"><?php echo clean($visa['country_name']); ?> VISA</h2>
                                <ul class="list-unstyled small text-muted mb-4">
                                    <li class="mb-1"><i class="bi bi-clock me-2"></i>Processing: <strong><?php echo clean($visa['processing_time']); ?></strong></li>
                                    <li><i class="bi bi-file-earmark-check me-2"></i>Docs Checklist Included</li>
                                </ul>
                                
                                <div class="country-card-meta mt-auto gap-2 flex-wrap">
                                    <div class="country-card-price">
                                        <span>Starts from</span>
                                        $<?php echo number_format($visa['price'], 2); ?>
                                    </div>
                                    <a href="visa-details/<?php echo $visa['id']; ?>" class="btn btn-primary-custom px-3 py-2 btn-sm text-white font-medium">Apply Now <span class="visually-hidden">for <?php echo clean($visa['country_name']); ?> VISA</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-5">
                    <i class="bi bi-passport-fill text-muted display-4 mb-3 d-block"></i>
                    <h3 class="fw-bold">No VISA Packages Found</h3>
                    <p class="text-muted">We currently don't have any VISA options configured. Please contact our head office for manual inquiries.</p>
                </div>
            <?php endif; ?>

            <!-- No search results notification (toggled via JS) -->
            <div class="col-span-full text-center py-5 d-none" id="no-visas-message">
                <i class="bi bi-exclamation-circle-fill text-muted display-4 mb-3 d-block"></i>
                <h3 class="fw-bold">No Matching Countries</h3>
                <p class="text-muted">No visa destinations match your current filter parameters. Please broaden your search criteria.</p>
            </div>
        </div>

    </div>
</section>

<!-- Call to Action Section -->
<section class="section-padding bg-green border-top">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Country Not Listed?</h2>
        <p class="text-muted mb-4 max-w-md mx-auto">Don't worry, we process applications for over 150 countries worldwide. Talk directly to our lead immigration consultant.</p>
        <a href="contact" class="btn btn-primary-custom px-5 py-3">Inquire Manually</a>
    </div>
</section>

<!-- Trigger filters on load if queries were passed -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterForm = document.getElementById('visa-filter-form');
        if (filterForm) {
            // Trigger local filter event manually
            const searchInput = document.getElementById('filter-search');
            if (searchInput && searchInput.value !== '') {
                searchInput.dispatchEvent(new Event('input'));
            }
            const typeSelect = document.getElementById('filter-type');
            if (typeSelect && typeSelect.value !== '') {
                typeSelect.dispatchEvent(new Event('change'));
            }
        }
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
