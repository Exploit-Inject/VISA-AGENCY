<?php
/**
 * Privacy Policy Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
$page_title = "Privacy Policy";

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-8 sm:py-12 lg:py-14 text-center bg-soft border-bottom">
    <div class="container px-3 sm:px-4 py-2">
        <h1 class="fw-bold text-2xl sm:text-4xl lg:text-5xl mb-3">Privacy Policy</h1>
        <p class="text-muted max-w-lg mx-auto mb-0 text-sm sm:text-base">Effective Date: June 02, 2026. Learn how we handle your passport scans and personal details.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container px-3 sm:px-4">
        <div class="max-w-4xl mx-auto lh-lg text-dark text-sm sm:text-base">
            <div>
                
                <h3 class="fw-bold mb-3">1. Information We Collect</h3>
                <p class="mb-4 text-muted">To compile visa application files and verify airline seats, we collect personal information, including: Full Name, email address, phone contact number, passport number, planned travel dates, and uploaded digital scans of passports.</p>

                <h3 class="fw-bold mb-3">2. How We Secure Data</h3>
                <p class="mb-4 text-muted">All uploaded passport scans are encrypted, renamed with secure hashes, and placed in directories configured with file execution blocks. Direct access is limited strictly to authorized operations administrators.</p>

                <h3 class="fw-bold mb-3">3. Share of Information</h3>
                <p class="mb-4 text-muted">We share your details exclusively with targeted travel service providers (like airlines, consolidator desks, and hotel voucher issuing systems) and official consulates. We never sell your database records to third-party marketing companies.</p>

                <h3 class="fw-bold mb-3">4. Cookies & Logs</h3>
                <p class="mb-4 text-muted">Our website uses cookies and sessions to store CSRF safety hashes and user login statuses. Traffic mapping is logged anonymously using Google Analytics integrations.</p>

                <h3 class="fw-bold mb-3">5. Your Consent</h3>
                <p class="mb-0 text-muted">By submitting files and reservation request details via our online forms, you consent to our collection, processing, and transfer guidelines as outlined in this policy.</p>

            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
