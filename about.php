<?php
/**
 * About Us Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
$page_title = "About Us";
$active_page = "about";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner -->
<section class="py-8 sm:py-12 lg:py-14 text-center bg-soft border-bottom">
    <div class="container px-3 sm:px-4 py-2">
        <span class="text-primary-color uppercase fw-bold small tracking-widest d-block mb-2">Our Profile</span>
        <h1 class="fw-bold text-2xl sm:text-4xl lg:text-5xl mb-3">About <?php echo clean($site_name); ?></h1>
        <p class="text-muted max-w-lg mx-auto mb-0 text-sm sm:text-base">Learn about our foundational principles, experienced immigration advisory, and premium reservation network.</p>
    </div>
</section>

<!-- Company Details -->
<section class="section-padding">
    <div class="container px-3 sm:px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center mb-8 sm:mb-12">
            <div class="lg:col-span-6">
                <span class="badge bg-green text-dark px-3 py-2 rounded-pill mb-3 fw-semibold">Established 2018</span>
                <h2 class="fw-bold text-xl sm:text-2xl lg:text-3xl mb-4">Your Trustworthy Partner in Global Tourism</h2>
                <p class="text-muted lh-lg mb-3 text-sm sm:text-base"><?php echo clean($site_name); ?> was founded on the principles of speed, premium security, and comprehensive consulting clarity. Over the years, we have helped thousands of leisure travelers, corporate executives, and students navigate the intricate maze of consular documentation and ticketing configurations.</p>
                <p class="text-muted lh-lg text-sm sm:text-base">We manage dynamic liasion pipelines with major airline consolidators, international hotel chains, and local support teams at global hubs to provide a complete, premium ecosystem for our clients.</p>
            </div>
            <div class="lg:col-span-6">
                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    <div class="p-4 sm:p-6 bg-soft border text-center rounded-2xl">
                        <h3 class="fw-bold text-primary-color text-2xl sm:text-4xl mb-1 sm:mb-2">15k+</h3>
                        <span class="text-dark small fw-semibold">Visas Approved</span>
                    </div>
                    <div class="p-4 sm:p-6 bg-soft border text-center rounded-2xl">
                        <h3 class="fw-bold text-primary-color text-2xl sm:text-4xl mb-1 sm:mb-2">98%</h3>
                        <span class="text-dark small fw-semibold">Success Rate</span>
                    </div>
                    <div class="p-4 sm:p-6 bg-soft border text-center rounded-2xl">
                        <h3 class="fw-bold text-primary-color text-2xl sm:text-4xl mb-1 sm:mb-2">120+</h3>
                        <span class="text-dark small fw-semibold">Destinations</span>
                    </div>
                    <div class="p-4 sm:p-6 bg-soft border text-center rounded-2xl">
                        <h3 class="fw-bold text-primary-color text-2xl sm:text-4xl mb-1 sm:mb-2">24/7</h3>
                        <span class="text-dark small fw-semibold">Support Teams</span>
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-8 sm:my-12" style="border-top: 1px solid var(--border-color); opacity: 1;">

        <!-- Vision and Values -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 text-center mt-4">
            <div class="card p-5 sm:p-6 border-0 bg-soft h-full rounded-2xl">
                <div class="fs-1 text-primary-color mb-3"><i class="bi bi-compass"></i></div>
                <h4 class="fw-bold text-lg">Our Mission</h4>
                <p class="text-muted small mb-0">To make international travel, education, and immigration clearances hassle-free, secure, and clear for every single client.</p>
            </div>
            <div class="card p-5 sm:p-6 border-0 bg-soft h-full rounded-2xl">
                <div class="fs-1 text-primary-color mb-3"><i class="bi bi-eye"></i></div>
                <h4 class="fw-bold text-lg">Our Vision</h4>
                <p class="text-muted small mb-0">To lead the South Asian market as the most secure, technology-driven premium travel agency and visa advisor by 2030.</p>
            </div>
            <div class="card p-5 sm:p-6 border-0 bg-soft h-full rounded-2xl">
                <div class="fs-1 text-primary-color mb-3"><i class="bi bi-suit-heart"></i></div>
                <h4 class="fw-bold text-lg">Our Core Values</h4>
                <p class="text-muted small mb-0">Absolute transparency, compliance with local laws, security of client documents, and unmatched responsive services.</p>
            </div>
        </div>

        <hr class="my-8 sm:my-12" style="border-top: 1px solid var(--border-color); opacity: 1;">

        <!-- Premium Services Block (from Owner's Copy) -->
        <div class="p-4 sm:p-8 lg:p-10 bg-white border rounded-2xl shadow-sm" style="border-color: var(--border-color) !important;">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                <div class="lg:col-span-6">
                    <span class="text-primary-color uppercase fw-bold small tracking-widest d-block mb-2">Our Premium Services</span>
                    <h3 class="fw-bold text-xl sm:text-2xl lg:text-3xl mb-3">Fly Anywhere with 900+ Airlines across 70+ Countries!</h3>
                    <p class="text-muted lh-lg mb-0 text-sm sm:text-base">We provide premium international and domestic ticketing solutions tailored to your budget and travel preferences. Beyond flight tickets, we offer a complete travel advisory suite to ensure a seamless global journey.</p>
                </div>
                <div class="lg:col-span-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div class="p-4 sm:p-5 bg-soft border rounded-2xl h-full">
                            <h5 class="fw-bold mb-2 fs-6 text-dark"><i class="bi bi-building text-primary-color me-2"></i>Hotel Booking</h5>
                            <p class="text-muted small mb-0">Best rates at top properties and luxury hotels worldwide.</p>
                        </div>
                        <div class="p-4 sm:p-5 bg-soft border rounded-2xl h-full">
                            <h5 class="fw-bold mb-2 fs-6 text-dark"><i class="bi bi-passport text-primary-color me-2"></i>Visa Support</h5>
                            <p class="text-muted small mb-0">End-to-end support for successful visa approval.</p>
                        </div>
                        <div class="p-4 sm:p-5 bg-soft border rounded-2xl h-full">
                            <h5 class="fw-bold mb-2 fs-6 text-dark"><i class="bi bi-gift text-primary-color me-2"></i>Holiday Packages</h5>
                            <p class="text-muted small mb-0">Handpicked destinations and customized travel packages.</p>
                        </div>
                        <div class="p-4 sm:p-5 bg-soft border rounded-2xl h-full">
                            <h5 class="fw-bold mb-2 fs-6 text-dark"><i class="bi bi-people text-primary-color me-2"></i>Group Travel</h5>
                            <p class="text-muted small mb-0">Seamlessly organized corporate and family group tours.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
