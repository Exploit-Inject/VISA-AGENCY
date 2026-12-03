<?php
/**
 * Shared Frontend Header Template
 */

// Protect direct script access
if (!defined('SECURE_ACCESS')) {
    define('SECURE_ACCESS', true);
}

// Load global configuration and utility functions
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';

// Fetch current setting configurations
$site_settings = get_settings();
$site_name = get_setting('site_name', 'AeroVisa & Travels');
$site_desc = get_setting('site_description', 'Premium VISA processing & Travel Bookings');
$site_email = get_setting('contact_email', '');
$site_phone = get_setting('contact_phone', '');
$site_address = get_setting('contact_address', '');
$site_logo = get_setting('logo_url', '');
$site_favicon = get_setting('favicon_url', '');
$whatsapp_number = get_setting('whatsapp_number', '');
$hotline_phone = get_setting('hotline_phone', '');
$hotline_display = !empty($hotline_phone) ? $hotline_phone : (!empty($site_phone) ? $site_phone : $whatsapp_number);

// Prepare SEO metadata
$current_title = isset($page_title) ? clean($page_title) . " | " . clean($site_name) : clean($site_name) . " - Premium Travel & VISA Agency";
$current_desc = isset($meta_description) ? clean($meta_description) : clean($site_desc);
$current_og_image = isset($page_og_image) ? clean($page_og_image) : (empty($site_logo) ? BASE_URL . 'assets/images/logo-default.png' : BASE_URL . clean($site_logo));
$current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

// Generate CSRF token for all forms
$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Optimization Meta Tags -->
    <title><?php echo $current_title; ?></title>
    <meta name="description" content="<?php echo $current_desc; ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo $current_url; ?>">

    <!-- Schema.org Markup -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "TravelAgency",
      "name": "<?php echo clean($site_name); ?>",
      "image": "<?php echo $current_og_image; ?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo clean($site_address); ?>",
        "addressLocality": "Dhaka",
        "addressCountry": "BD"
      },
      "telephone": "<?php echo clean($site_phone); ?>",
      "email": "<?php echo clean($site_email); ?>",
      "url": "<?php echo BASE_URL; ?>"
    }
    </script>

    <!-- Open Graph Protocol Tags (Facebook, LinkedIn) -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo $current_title; ?>">
    <meta property="og:description" content="<?php echo $current_desc; ?>">
    <meta property="og:image" content="<?php echo $current_og_image; ?>">
    <meta property="og:url" content="<?php echo $current_url; ?>">
    <meta property="og:site_name" content="<?php echo clean($site_name); ?>">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $current_title; ?>">
    <meta name="twitter:description" content="<?php echo $current_desc; ?>">
    <meta name="twitter:image" content="<?php echo $current_og_image; ?>">

    <!-- Favicon -->
    <?php if (!empty($site_favicon)): ?>
        <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL . clean($site_favicon); ?>">
    <?php else: ?>
        <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL; ?>assets/images/favicon-default.png">
    <?php endif; ?>

    <!-- Font Family - Google Fonts Outfit & Archivo Black -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Stylesheets Dependencies (Tailwind CSS + Bootstrap 5.3 + Bootstrap Icons + Custom CSS) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        corePlugins: {
          preflight: false,
        },
        theme: {
          extend: {
            colors: {
              brand: '#ff6b35',
              'brand-hover': '#e0531f',
              'brand-dark': '#1a1d20',
              'brand-soft': '#faf9f6',
              'brand-green': '#eef5f3',
            }
          }
        }
      }
    </script>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=2.0">
    
    <!-- Google Analytics Integration -->
    <?php 
    $ga_code = get_setting('google_analytics');
    if (!empty($ga_code) && $ga_code !== 'UA-XXXXX-Y'): 
    ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo clean($ga_code); ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?php echo clean($ga_code); ?>');
    </script>
    <?php endif; ?>
</head>
<body>

    <!-- Sticky Glassmorphism Header Navbar -->
    <header class="fixed-top w-full z-50">
        <nav class="navbar navbar-expand-lg navbar-custom glass-panel py-2.5 lg:py-3">
            <div class="container-fluid max-w-[1440px] mx-auto px-3 sm:px-5 lg:px-6 xl:px-10 flex items-center justify-between gap-2">
                <a class="navbar-brand d-flex align-items-center m-0 min-w-0 max-w-[calc(100%-56px)] lg:max-w-none" href="<?php echo BASE_URL; ?>">
                    <?php if (!empty($site_logo)): ?>
                        <img src="<?php echo BASE_URL . clean($site_logo); ?>" alt="<?php echo clean($site_name); ?> Logo" class="header-logo-img me-2 shrink-0 h-11 sm:h-14 lg:h-16 xl:h-[74px] w-auto object-contain">
                        <span class="fw-700 text-dark d-flex align-items-center header-logo-text text-base sm:text-lg lg:text-xl xl:text-2xl truncate">
                            <?php echo clean($site_name); ?>
                        </span>
                    <?php else: ?>
                        <!-- Standard Fallback Logo -->
                        <span class="fw-700 text-dark d-flex align-items-center header-logo-text text-lg sm:text-xl xl:text-2xl truncate">
                            <span class="text-primary-color me-2"><i class="bi bi-airplane-engines"></i></span>
                            <span class="truncate"><?php echo clean($site_name); ?></span>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Hamburger Menu Trigger (Mobile & Tablet) -->
                <button class="navbar-toggler p-2 rounded-lg border border-gray-200 bg-white/80 shrink-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="toggler-icon"></span>
                </button>

                <!-- Navigation Links -->
                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav mx-auto mb-3 mb-lg-0 flex flex-col lg:flex-row lg:items-center gap-1 xl:gap-2">
                        <li class="nav-item">
                            <a class="nav-link-custom block text-base lg:text-[15px] xl:text-[17px] px-3 lg:px-2.5 xl:px-4 py-2 whitespace-nowrap <?php echo (!isset($active_page) || $active_page === 'home') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-custom block text-base lg:text-[15px] xl:text-[17px] px-3 lg:px-2.5 xl:px-4 py-2 whitespace-nowrap <?php echo (isset($active_page) && $active_page === 'visa') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>visa">VISA</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-custom block text-base lg:text-[15px] xl:text-[17px] px-3 lg:px-2.5 xl:px-4 py-2 whitespace-nowrap <?php echo (isset($active_page) && $active_page === 'flight') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>flight">Flight</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-custom block text-base lg:text-[15px] xl:text-[17px] px-3 lg:px-2.5 xl:px-4 py-2 whitespace-nowrap <?php echo (isset($active_page) && $active_page === 'hotel') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>hotel">Hotel</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-custom block text-base lg:text-[15px] xl:text-[17px] px-3 lg:px-2.5 xl:px-4 py-2 whitespace-nowrap <?php echo (isset($active_page) && $active_page === 'blog') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>blog">Blog</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-custom block text-base lg:text-[15px] xl:text-[17px] px-3 lg:px-2.5 xl:px-4 py-2 whitespace-nowrap <?php echo (isset($active_page) && $active_page === 'about') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>about">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-custom block text-base lg:text-[15px] xl:text-[17px] px-3 lg:px-2.5 xl:px-4 py-2 whitespace-nowrap <?php echo (isset($active_page) && $active_page === 'contact') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>contact">Contact Us</a>
                        </li>
                    </ul>
                    
                    <!-- Call To Action Buttons -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 lg:gap-2 shrink-0 mt-2 lg:mt-0">
                        <?php if (!empty($whatsapp_number)): ?>
                            <a href="<?php echo build_whatsapp_url($whatsapp_number, 'Hello, I want to inquire about visa/travel services.'); ?>" target="_blank" class="btn btn-hotline-custom text-white text-sm xl:text-base px-4 py-2.5 whitespace-nowrap">
                                <i class="bi bi-whatsapp me-2"></i><?php echo clean($hotline_display); ?>
                            </a>
                        <?php endif; ?>
                        <a href="<?php echo BASE_URL; ?>visa" class="btn btn-primary-custom text-white text-sm xl:text-base px-4 xl:px-5 py-2.5 whitespace-nowrap">Apply Now</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Content padding spacer for fixed header navbar -->
    <div class="header-spacer pt-[68px] sm:pt-[80px] lg:pt-[90px] xl:pt-[100px]"></div>
