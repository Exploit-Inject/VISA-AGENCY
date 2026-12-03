<?php
/**
 * Contact Us Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
$page_title = "Contact Us";
$active_page = "contact";

require_once __DIR__ . '/includes/header.php';

$hotline_phone = get_setting('hotline_phone', '');
$custom_phone_label = get_setting('custom_phone_label', '');
$custom_phone_number = get_setting('custom_phone_number', '');
?>

<!-- Header Banner -->
<section class="py-8 sm:py-12 lg:py-14 text-center bg-soft border-bottom">
    <div class="container px-3 sm:px-4 py-2">
        <span class="text-primary-color uppercase fw-bold small tracking-widest d-block mb-2">Get in Touch</span>
        <h1 class="fw-bold text-2xl sm:text-4xl lg:text-5xl mb-3">Contact Our Offices</h1>
        <p class="text-muted max-w-lg mx-auto mb-0 text-sm sm:text-base">Have questions about document requirements or tickets? Reach out to us directly or drop us a message.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="section-padding">
    <div class="container px-3 sm:px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            
            <!-- Left Column: Contact details and office profile -->
            <div class="lg:col-span-5">
                <div class="contact-info-box p-5 sm:p-8">
                    <span class="badge bg-white text-dark px-3 py-2 rounded-pill mb-4 fw-semibold border">Office Contacts</span>
                    <h2 class="fw-bold mb-4">Direct Touchpoints</h2>
                    <p class="text-muted mb-5 lh-lg">Visit our main hub during working hours (9:00 AM - 7:00 PM, Saturday to Thursday) or chat with us on WhatsApp for emergency travel assistance.</p>
                    
                    <!-- Address -->
                    <?php if (!empty($site_address)): ?>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <h3 class="fw-bold mb-1 fs-6">Head Office Location</h3>
                                <p class="text-muted small mb-0"><?php echo clean($site_address); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Phone -->
                    <?php if (!empty($site_phone)): ?>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="bi bi-telephone-fill"></i></div>
                            <div>
                                <h3 class="fw-bold mb-1 fs-6">Direct Line</h3>
                                <p class="text-muted small mb-0"><?php echo clean($site_phone); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Hotline -->
                    <?php if (!empty($hotline_phone)): ?>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="bi bi-headset"></i></div>
                            <div>
                                <h3 class="fw-bold mb-1 fs-6">Hotline</h3>
                                <p class="text-muted small mb-0"><?php echo clean($hotline_phone); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Custom Contact -->
                    <?php if (!empty($custom_phone_number)): ?>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="bi bi-telephone-plus-fill"></i></div>
                            <div>
                                <h3 class="fw-bold mb-1 fs-6"><?php echo !empty($custom_phone_label) ? clean($custom_phone_label) : 'Visa Support'; ?></h3>
                                <p class="text-muted small mb-0"><?php echo clean($custom_phone_number); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Email -->
                    <?php if (!empty($site_email)): ?>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><i class="bi bi-envelope-fill"></i></div>
                            <div>
                                <h3 class="fw-bold mb-1 fs-6">Official Email</h3>
                                <p class="text-muted small mb-0"><?php echo clean($site_email); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- WhatsApp details -->
                    <?php if ($whatsapp_phone = get_setting('whatsapp_number')): ?>
                        <div class="contact-info-item">
                            <div class="contact-info-icon" style="background-color: #25d366; color: white;"><i class="bi bi-whatsapp"></i></div>
                            <div>
                                <h3 class="fw-bold mb-1 fs-6">Instant Support</h3>
                                <a href="https://api.whatsapp.com/send?phone=<?php echo clean($whatsapp_phone); ?>" target="_blank" class="text-dark small">+<?php echo clean($whatsapp_phone); ?> (Chat Now)</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Interactive Form -->
            <div class="lg:col-span-7">
                <div class="card border-0 shadow-lg p-4 sm:p-6" style="border-radius: var(--border-radius-md); border: 1px solid var(--border-color) !important;">
                    <div class="card-body p-1 sm:p-2">
                        <h3 class="fw-bold text-xl sm:text-2xl mb-3">Send a Message</h3>
                        <p class="text-muted small mb-4">Complete the message fields below. Our customer support desk will receive your submission, save it to the dashboard, and redirect you to WhatsApp.</p>
                        
                        <form id="contact-form">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                <!-- Name -->
                                <div>
                                    <div class="form-group-custom mb-0">
                                        <label for="contact-name">Full Name *</label>
                                        <input type="text" class="form-control form-control-custom w-full" id="contact-name" name="name" placeholder="John Doe" required>
                                    </div>
                                </div>
                                <!-- Phone -->
                                <div>
                                    <div class="form-group-custom mb-0">
                                        <label for="contact-phone">Phone Number (WhatsApp) *</label>
                                        <input type="tel" class="form-control form-control-custom w-full" id="contact-phone" name="phone" placeholder="e.g. +88017..." required>
                                    </div>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="form-group-custom mb-3">
                                <label for="contact-email">Email Address *</label>
                                <input type="email" class="form-control form-control-custom w-full" id="contact-email" name="email" placeholder="name@domain.com" required>
                            </div>

                            <!-- Subject -->
                            <div class="form-group-custom mb-3">
                                <label for="contact-subject">Subject *</label>
                                <input type="text" class="form-control form-control-custom w-full" id="contact-subject" name="subject" placeholder="What are you writing about?" required>
                            </div>

                            <!-- Message -->
                            <div class="form-group-custom mb-4">
                                <label for="contact-message">Message Details *</label>
                                <textarea class="form-control form-control-custom w-full" id="contact-message" name="message" rows="5" placeholder="Type your message details here..." required></textarea>
                            </div>

                            <!-- Submit button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary-custom py-3 text-white">
                                    <i class="bi bi-send-fill me-2"></i>Send Secure Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Google Map Embed Section -->
<section class="w-full p-0 border-top h-[280px] sm:h-[360px] lg:h-[450px]">
    <!-- Standard Dhaka Gulshan office coordinate map embed (Premium gray tone map style parameter) -->
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.139433433555!2d90.41372551498144!3d23.77800729463588!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1m3!1d1152!2d90.4162!3d23.778!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbd!4v1680000000000!5m2!1sen!2sbd" 
        width="100%" 
        height="100%" 
        style="border:0; filter: grayscale(1) contrast(1.1) invert(0.08);" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade"
        title="<?php echo clean($site_name); ?> Office Location Map">
    </iframe>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
