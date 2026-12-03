<?php
/**
 * Shared Frontend Footer Template
 */

if (!defined('SECURE_ACCESS')) {
    define('SECURE_ACCESS', true);
}

// Fetch settings again if not loaded
$footer_site_name = get_setting('site_name', 'AeroVisa & Travels');
$footer_phone = get_setting('contact_phone', '');
$footer_email = get_setting('contact_email', '');
$footer_address = get_setting('contact_address', '');
$footer_text = get_setting('footer_text', '© 2026 AeroVisa & Travels. All rights reserved.');
$whatsapp_phone = get_setting('whatsapp_number', '');
$footer_logo = get_setting('logo_url', '');
$footer_hotline = get_setting('hotline_phone', '');
$footer_custom_label = get_setting('custom_phone_label', '');
$footer_custom_number = get_setting('custom_phone_number', '');
$footer_about_text = get_setting('footer_about_text', 'My Air Ticket is a premier international tourism agency specializing in expedited visa processing, personalized flight mapping, and curated luxury hotel reservations.');

// Set up custom message for floating button
$float_msg = "Hello! I am visiting your website and would like to inquire about VISA processing and travel services.";
$float_whatsapp_url = build_whatsapp_url($whatsapp_phone, $float_msg);
?>

    <!-- Floating WhatsApp Widget Button -->
    <?php if (!empty($whatsapp_phone)): ?>
        <a href="<?php echo $float_whatsapp_url; ?>" class="whatsapp-float animate-bounce" target="_blank" rel="noopener noreferrer" title="Chat with our Expert on WhatsApp" aria-label="Chat with our Expert on WhatsApp">
            <i class="bi bi-whatsapp"></i>
        </a>
    <?php endif; ?>

    <!-- Premium Footer Section -->
    <footer class="footer-custom mt-auto pt-12 sm:pt-16 lg:pt-20">
        <div class="container px-3 sm:px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
                
                <!-- Brand & Pitch Column -->
                <div class="sm:col-span-2 lg:col-span-4">
                    <h5 class="fw-bold text-white mb-4 text-lg sm:text-xl flex items-center">
                        <i class="bi bi-airplane-engines text-primary-color me-2"></i><?php echo clean($footer_site_name); ?>
                    </h5>
                    <p class="mb-4 text-secondary text-sm sm:text-base leading-relaxed">
                        <?php echo nl2br(clean($footer_about_text)); ?>
                    </p>
                    
                    <!-- Social Media Links -->
                    <div class="flex flex-wrap gap-2">
                        <?php if ($fb = get_setting('social_facebook')): ?>
                            <a href="<?php echo clean($fb); ?>" target="_blank" rel="noopener" class="social-icon-btn m-0" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <?php endif; ?>
                        <?php if ($tw = get_setting('social_twitter')): ?>
                            <a href="<?php echo clean($tw); ?>" target="_blank" rel="noopener" class="social-icon-btn m-0" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <?php endif; ?>
                        <?php if ($inst = get_setting('social_instagram')): ?>
                            <a href="<?php echo clean($inst); ?>" target="_blank" rel="noopener" class="social-icon-btn m-0" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <?php endif; ?>
                        <?php if ($li = get_setting('social_linkedin')): ?>
                            <a href="<?php echo clean($li); ?>" target="_blank" rel="noopener" class="social-icon-btn m-0" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <?php endif; ?>
                    </div>

                    <!-- Footer Brand Logo -->
                    <div class="mt-5">
                        <?php if (!empty($footer_logo)): ?>
                            <img src="<?php echo BASE_URL . clean($footer_logo); ?>" alt="<?php echo clean($footer_site_name); ?> Logo" class="h-16 sm:h-20 w-auto object-contain max-w-full">
                        <?php else: ?>
                            <span class="fs-4 fw-bold text-white d-flex align-items-center">
                                <span class="text-primary-color me-2 fs-4"><i class="bi bi-airplane-engines"></i></span>
                                <?php echo clean($footer_site_name); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Navigation Links Column -->
                <div class="lg:col-span-2">
                    <h5 class="fw-semibold mb-4 text-base sm:text-lg">Our Services</h5>
                    <ul class="footer-links space-y-2.5 text-sm sm:text-base">
                        <li><a href="<?php echo BASE_URL; ?>visa">VISA Processing</a></li>
                        <li><a href="<?php echo BASE_URL; ?>flight">Flight Reservations</a></li>
                        <li><a href="<?php echo BASE_URL; ?>hotel">Hotel Bookings</a></li>
                        <li><a href="<?php echo BASE_URL; ?>blog">Travel Blog</a></li>
                        <li><a href="<?php echo BASE_URL; ?>about">About Us</a></li>
                    </ul>
                </div>

                <!-- Help & Legal Column -->
                <div class="lg:col-span-2">
                    <h5 class="fw-semibold mb-4 text-base sm:text-lg">Support & Legal</h5>
                    <ul class="footer-links space-y-2.5 text-sm sm:text-base">
                        <li><a href="<?php echo BASE_URL; ?>faq">FAQs</a></li>
                        <li><a href="<?php echo BASE_URL; ?>contact">Contact Support</a></li>
                        <li><a href="<?php echo BASE_URL; ?>privacy">Privacy Policy</a></li>
                        <li><a href="<?php echo BASE_URL; ?>terms">Terms & Conditions</a></li>
                    </ul>
                </div>

                <!-- Direct Office Information Column -->
                <div class="sm:col-span-2 lg:col-span-4">
                    <h5 class="fw-semibold mb-4 text-base sm:text-lg">Head Office</h5>
                    <ul class="list-unstyled text-secondary lh-lg mb-0 text-sm sm:text-base">
                        <?php if (!empty($footer_address)): ?>
                            <li class="d-flex align-items-start mb-3">
                                <span class="text-primary-color me-3 shrink-0"><i class="bi bi-geo-alt-fill"></i></span>
                                <span class="break-words"><?php echo clean($footer_address); ?></span>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($footer_phone)): ?>
                            <li class="d-flex align-items-center mb-3">
                                <span class="text-primary-color me-3 shrink-0"><i class="bi bi-telephone-fill"></i></span>
                                <span><?php echo clean($footer_phone); ?></span>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($footer_hotline)): ?>
                            <li class="d-flex align-items-center mb-3">
                                <span class="text-primary-color me-3 shrink-0"><i class="bi bi-headset"></i></span>
                                <span>Hotline: <?php echo clean($footer_hotline); ?></span>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($footer_custom_number)): ?>
                            <li class="d-flex align-items-center mb-3">
                                <span class="text-primary-color me-3 shrink-0"><i class="bi bi-telephone-plus-fill"></i></span>
                                <span><?php echo !empty($footer_custom_label) ? clean($footer_custom_label) : 'Visa Support'; ?>: <?php echo clean($footer_custom_number); ?></span>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($footer_email)): ?>
                            <li class="d-flex align-items-center mb-3">
                                <span class="text-primary-color me-3 shrink-0"><i class="bi bi-envelope-fill"></i></span>
                                <span class="break-all"><?php echo clean($footer_email); ?></span>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

            </div>

            <!-- Footer Bottom Strip -->
            <div class="footer-bottom mt-10 sm:mt-12 pt-6 pb-6">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="text-center md:text-left">
                        <span class="small text-secondary"><?php echo clean($footer_text); ?></span>
                    </div>
                    
                    <!-- Payment Gateway Logos Preview -->
                    <div class="text-center md:text-right payment-gateways flex flex-col sm:flex-row items-center gap-2 sm:gap-3">
                        <span class="small text-secondary whitespace-nowrap">Accepted Payments:</span>
                        <img src="<?php echo BASE_URL; ?>assets/images/payments.png" alt="Accepted Payments" class="rounded max-h-14 sm:max-h-20 w-auto object-contain border border-white/10">
                    </div>
                </div>
            </div>

        </div>
    </footer>

    <!-- Scripts Dependencies: Bootstrap 5.3 + Custom Main JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
</body>
</html>
