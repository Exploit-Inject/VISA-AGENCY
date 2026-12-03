<?php
/**
 * Shared Admin Dashboard Header Layout Template
 */

// Protect direct script access
if (!defined('SECURE_ACCESS')) {
    define('SECURE_ACCESS', true);
}

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

// Verify Admin Session
require_admin_login();

// Retrieve page active states
$admin_active = isset($admin_page) ? $admin_page : 'dashboard';
$username = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'Admin';
$role = isset($_SESSION['admin_role']) ? $_SESSION['admin_role'] : 'Editor';
$admin_site_name = get_setting('site_name', 'AeroVisa & Travels');
$admin_site_favicon = get_setting('favicon_url', '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo clean($admin_site_name); ?> Dashboard | Travel Agency & VISA Panel</title>
    
    <!-- Favicon -->
    <?php if (!empty($admin_site_favicon)): ?>
        <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL . clean($admin_site_favicon); ?>">
    <?php else: ?>
        <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL; ?>assets/images/favicon-default.png">
    <?php endif; ?>

    <!-- Stylesheets Dependencies (Bootstrap 5 + Icons + Admin Custom styles) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/admin.css">
    
    <!-- Chart.js for analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="admin-body">

    <!-- Admin Sidebar Navigation -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-airplane-engines text-primary-color"></i>
            <span><?php echo clean($admin_site_name); ?></span>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/index.php" class="sidebar-link <?php echo $admin_active === 'dashboard' ? 'active' : ''; ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            
            <li class="sidebar-item mt-3 px-4 mb-2 small text-uppercase text-muted" style="letter-spacing: 0.05em; font-size: 0.75rem;">Inquiries Management</li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/visa-requests.php" class="sidebar-link <?php echo $admin_active === 'visa-requests' ? 'active' : ''; ?>">
                    <i class="bi bi-passport"></i> VISA Applications
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/flight-bookings.php" class="sidebar-link <?php echo $admin_active === 'flight-bookings' ? 'active' : ''; ?>">
                    <i class="bi bi-airplane"></i> Flight Bookings
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/hotel-bookings.php" class="sidebar-link <?php echo $admin_active === 'hotel-bookings' ? 'active' : ''; ?>">
                    <i class="bi bi-building"></i> Hotel Bookings
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/contacts.php" class="sidebar-link <?php echo $admin_active === 'contacts' ? 'active' : ''; ?>">
                    <i class="bi bi-envelope"></i> Contact Messages
                </a>
            </li>

            <li class="sidebar-item mt-3 px-4 mb-2 small text-uppercase text-muted" style="letter-spacing: 0.05em; font-size: 0.75rem;">Website Content</li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/visas.php" class="sidebar-link <?php echo $admin_active === 'visas' ? 'active' : ''; ?>">
                    <i class="bi bi-globe-americas"></i> VISA Packages
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/hotels.php" class="sidebar-link <?php echo $admin_active === 'hotels' ? 'active' : ''; ?>">
                    <i class="bi bi-building"></i> Hotel Packages
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/flights.php" class="sidebar-link <?php echo $admin_active === 'flights' ? 'active' : ''; ?>">
                    <i class="bi bi-airplane"></i> Flight Deals
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/blogs.php" class="sidebar-link <?php echo $admin_active === 'blogs' ? 'active' : ''; ?>">
                    <i class="bi bi-journal-text"></i> Blog Posts
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/blog-categories.php" class="sidebar-link <?php echo $admin_active === 'blog-categories' ? 'active' : ''; ?>">
                    <i class="bi bi-tags"></i> Blog Categories
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/banners.php" class="sidebar-link <?php echo $admin_active === 'banners' ? 'active' : ''; ?>">
                    <i class="bi bi-images"></i> Home Banners
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/company-ads.php" class="sidebar-link <?php echo $admin_active === 'excellence-gallery' ? 'active' : ''; ?>">
                    <i class="bi bi-megaphone"></i> Company Ads
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/about-company-ads.php" class="sidebar-link <?php echo $admin_active === 'about-company-ads' ? 'active' : ''; ?>">
                    <i class="bi bi-info-circle"></i> About Company Ads
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/visa-ads.php" class="sidebar-link <?php echo $admin_active === 'visa-ads' ? 'active' : ''; ?>">
                    <i class="bi bi-passport"></i> Visa Services Ads
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/flight-ads.php" class="sidebar-link <?php echo $admin_active === 'flight-ads' ? 'active' : ''; ?>">
                    <i class="bi bi-airplane"></i> Flight Deals Ads
                </a>
            </li>

            <li class="sidebar-item mt-3 px-4 mb-2 small text-uppercase text-muted" style="letter-spacing: 0.05em; font-size: 0.75rem;">System & Settings</li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/settings.php" class="sidebar-link <?php echo $admin_active === 'settings' ? 'active' : ''; ?>">
                    <i class="bi bi-gear"></i> General Settings
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?php echo BASE_URL; ?>admin/users.php" class="sidebar-link <?php echo $admin_active === 'users' ? 'active' : ''; ?>">
                    <i class="bi bi-people"></i> Administrators
                </a>
            </li>
            
            <li class="sidebar-item mt-4 border-top border-secondary pt-3">
                <a href="<?php echo BASE_URL; ?>admin/logout.php" class="sidebar-link text-danger">
                    <i class="bi bi-box-arrow-right text-danger"></i> Sign Out
                </a>
            </li>
        </ul>
    </aside>

    <!-- Content Layout Wrapper -->
    <main class="admin-content">
        
        <!-- Top Navigation Bar -->
        <nav class="admin-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <!-- Mobile toggler button -->
                <button class="btn btn-light d-lg-none me-3" id="sidebarToggle" aria-label="Toggle Navigation">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <h4 class="fw-bold m-0 text-dark"><?php echo isset($page_header) ? clean($page_header) : 'Admin Panel'; ?></h4>
            </div>

            <!-- Profile Summary Dropdown -->
            <div class="d-flex align-items-center gap-3">
                <a href="<?php echo BASE_URL; ?>" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-3"><i class="bi bi-globe me-1"></i>View Site</a>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2 border" type="button" id="adminProfileMenu" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 20px; padding: 6px 16px;">
                        <i class="bi bi-person-circle fs-5"></i>
                        <span><?php echo clean($username); ?></span>
                        <span class="badge bg-dark rounded-pill fs-7 py-1"><?php echo clean($role); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2" aria-labelledby="adminProfileMenu" style="border-radius: 12px; width: 200px;">
                        <li><a class="dropdown-item py-2" style="border-radius: 8px;" href="<?php echo BASE_URL; ?>admin/settings.php"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><a class="dropdown-item py-2" style="border-radius: 8px;" href="<?php echo BASE_URL; ?>admin/users.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2 text-danger" style="border-radius: 8px;" href="<?php echo BASE_URL; ?>admin/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
                    </ul>
                </div>
            </div>
        </nav>
