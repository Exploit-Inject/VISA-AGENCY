<?php
/**
 * Homepage Router File - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
$page_title = "Home";
$active_page = "home";

require_once __DIR__ . '/includes/header.php';

// Fetch Dynamic Banners from Database
try {
    $banner_stmt = $pdo->query("SELECT * FROM banners ORDER BY order_index ASC");
    $banners = $banner_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch banners: " . $e->getMessage());
    $banners = [];
}

// Fetch Popular VISA Destinations
try {
    $visa_stmt = $pdo->query("SELECT * FROM visas WHERE status = 'Active' AND country_name != 'Saudi Arabia' ORDER BY price ASC LIMIT 18");
    $popular_visas = $visa_stmt->fetchAll();
    
    // Fetch unique countries for search dropdown (excluding Saudi Arabia on Home)
    $countries_stmt = $pdo->query("SELECT DISTINCT id, country_name FROM visas WHERE status = 'Active' AND country_name != 'Saudi Arabia' ORDER BY country_name ASC");
    $search_countries = $countries_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch visas: " . $e->getMessage());
    $popular_visas = [];
    $search_countries = [];
}

// Fetch Latest Blog Posts
try {
    $blog_stmt = $pdo->query("SELECT b.*, c.name as category_name FROM blogs b LEFT JOIN blog_categories c ON b.category_id = c.id WHERE b.status = 'Published' ORDER BY b.created_at DESC LIMIT 9");
    $latest_blogs = $blog_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch blogs: " . $e->getMessage());
    $latest_blogs = [];
}

// Fetch Popular Hotel Packages
try {
    $hotel_stmt = $pdo->query("SELECT * FROM hotels WHERE status = 'Active' ORDER BY id DESC LIMIT 27");
    $popular_hotels = $hotel_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch hotels: " . $e->getMessage());
    $popular_hotels = [];
}

// Fetch Popular Flights
try {
    $flight_stmt = $pdo->query("SELECT * FROM flights WHERE status = 'Active' ORDER BY id DESC LIMIT 18");
    $popular_flights = $flight_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch flights: " . $e->getMessage());
    $popular_flights = [];
}

// Fetch Company Ads / Promotions
try {
    $ads_stmt = $pdo->query("SELECT * FROM company_ads ORDER BY order_index ASC");
    $company_ads = $ads_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch company ads: " . $e->getMessage());
    $company_ads = [];
}

// Fetch About Company Ads
try {
    $about_stmt = $pdo->query("SELECT * FROM about_ads ORDER BY order_index ASC");
    $about_ads = $about_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch about ads: " . $e->getMessage());
    $about_ads = [];
}

// Fetch Visa Ads
try {
    $visa_ads_stmt = $pdo->query("SELECT * FROM visa_ads ORDER BY order_index ASC");
    $visa_ads = $visa_ads_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch visa ads: " . $e->getMessage());
    $visa_ads = [];
}

// Fetch Flight Ads
try {
    $flight_ads_stmt = $pdo->query("SELECT * FROM flight_ads ORDER BY order_index ASC");
    $flight_ads = $flight_ads_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch flight ads: " . $e->getMessage());
    $flight_ads = [];
}
?>

<!-- 1. Hero Banner Slider Section -->
<section class="hero-slider-container">
    <?php if (!empty($banners)): ?>
        <?php foreach ($banners as $index => $banner): ?>
            <div class="hero-slide <?php echo $index === 0 ? 'active' : ''; ?>" style="background-image: url('<?php echo clean($banner['image_path']); ?>');">
                <div class="hero-content">
                    <div class="container px-3 sm:px-4">
                        <div class="max-w-3xl">
                            <span class="badge bg-primary text-white px-3 py-2 rounded-pill mb-3 text-xs sm:text-sm inline-block animate-fade"><?php echo clean($banner['subtitle']); ?></span>
                            <h1 class="hero-title"><?php echo clean($banner['title']); ?></h1>
                            <p class="hero-subtitle">Experience smooth global transitions with our boutique travel administration, customized routes, and rapid visa configurations.</p>
                            <div class="hero-btns flex flex-col sm:flex-row gap-3">
                                <a href="<?php echo clean($banner['link_url']); ?>" class="btn btn-primary-custom px-6 py-3 text-center">Explore Now</a>
                                <a href="#why-choose-us" class="btn btn-outline-light px-6 py-3 text-center" style="border-radius: var(--border-radius-md);">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <!-- Default Fallback Slide -->
        <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80');">
            <div class="hero-content">
                <div class="container px-3 sm:px-4">
                    <div class="max-w-3xl">
                        <span class="badge bg-primary text-white px-3 py-2 rounded-pill mb-3 text-xs sm:text-sm inline-block">Connecting You Globally</span>
                        <h1 class="hero-title">900+ Airlines | 70+ Countries</h1>
                        <p class="hero-subtitle">Your One-Stop Solution for Domestic & International Air Tickets, Smart Hotel Reservations, and Reliable Visa Assistance.</p>
                        <div class="hero-btns flex flex-col sm:flex-row gap-3">
                            <a href="visa" class="btn btn-primary-custom px-6 py-3 text-center">Apply VISA Now</a>
                            <a href="contact" class="btn btn-outline-light px-6 py-3 text-center" style="border-radius: var(--border-radius-md);">Talk With Expert</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Slider Control Buttons -->
    <div class="hero-ctrl">
        <button class="hero-ctrl-btn prev" aria-label="Previous Slide"><i class="bi bi-chevron-left"></i></button>
        <button class="hero-ctrl-btn next" aria-label="Next Slide"><i class="bi bi-chevron-right"></i></button>
    </div>
</section>

<!-- 2. Integrated Booking & Search Tabs Widget -->
<section class="container px-3 sm:px-4 search-widget-wrapper">
    <div class="card search-card glass-panel">
        <div class="search-tabs">
            <button class="search-tab-btn active" data-tab="visa">
                <i class="bi bi-passport"></i> Apply VISA
            </button>
            <button class="search-tab-btn" data-tab="flight">
                <i class="bi bi-airplane"></i> Book Flight
            </button>
            <button class="search-tab-btn" data-tab="hotel">
                <i class="bi bi-building"></i> Find Hotels
            </button>
        </div>
        <div class="card-body bg-white p-0">
            <!-- VISA Tab Content -->
            <div class="search-tab-content active" id="visa-tab-content">
                <form action="visa.php" method="GET">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 lg:gap-4 items-end">
                        <div class="lg:col-span-5">
                            <div class="form-group-custom mb-0">
                                <label for="visa-destination"><i class="bi bi-geo-alt me-1"></i>Select Destination Country</label>
                                <select class="form-select form-control-custom w-full" id="visa-destination" name="search">
                                    <option value="">Where do you want to go?</option>
                                    <?php foreach ($search_countries as $c): ?>
                                        <option value="<?php echo clean($c['country_name']); ?>"><?php echo clean($c['country_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="lg:col-span-4">
                            <div class="form-group-custom mb-0">
                                <label for="visa-type"><i class="bi bi-person-badge me-1"></i>VISA Type</label>
                                <select class="form-select form-control-custom w-full" id="visa-type" name="type">
                                    <option value="">All VISA Types</option>
                                    <option value="Tourist">Tourist VISA</option>
                                    <option value="Student">Student VISA</option>
                                    <option value="Work">Work Permit</option>
                                    <option value="Umrah">Umrah VISA</option>
                                </select>
                            </div>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <button type="submit" class="btn btn-primary-custom w-full py-3"><i class="bi bi-search me-2"></i>Search VISA</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- FLIGHT Tab Content -->
            <div class="search-tab-content" id="flight-tab-content">
                <form id="search-flight-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 lg:gap-4">
                        <div class="lg:col-span-3">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-geo-alt-fill me-1"></i>From</label>
                                <input type="text" name="departure_from" class="form-control form-control-custom w-full" placeholder="Departure City/Airport" required>
                            </div>
                        </div>
                        <div class="lg:col-span-3">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-geo-fill me-1"></i>To</label>
                                <input type="text" name="arrival_to" class="form-control form-control-custom w-full" placeholder="Arrival City/Airport" required>
                            </div>
                        </div>
                        <div class="lg:col-span-2">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-calendar-event me-1"></i>Departure Date</label>
                                <input type="date" name="departure_date" class="form-control form-control-custom w-full" required>
                            </div>
                        </div>
                        <div class="lg:col-span-2">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-calendar-event-fill me-1"></i>Return Date</label>
                                <input type="date" name="return_date" class="form-control form-control-custom w-full">
                            </div>
                        </div>
                        <div class="lg:col-span-2">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-people me-1"></i>Passengers</label>
                                <input type="number" name="passengers" class="form-control form-control-custom w-full" min="1" value="1" required>
                            </div>
                        </div>
                        <div class="lg:col-span-4">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-stars me-1"></i>Cabin Class</label>
                                <select name="cabin_class" class="form-select form-control-custom w-full" required>
                                    <option value="Economy">Economy Class</option>
                                    <option value="Premium Economy">Premium Economy</option>
                                    <option value="Business">Business Class</option>
                                    <option value="First">First Class</option>
                                </select>
                            </div>
                        </div>
                        <div class="lg:col-span-4">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-person me-1"></i>Full Name</label>
                                <input type="text" name="full_name" class="form-control form-control-custom w-full" placeholder="Enter Full Name" required>
                            </div>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-4">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-telephone me-1"></i>Phone (WhatsApp)</label>
                                <input type="tel" name="phone" class="form-control form-control-custom w-full" placeholder="Enter WhatsApp Number" required>
                            </div>
                        </div>
                        <input type="hidden" name="email" value="customer@aerovisa.com">
                        <div class="sm:col-span-2 lg:col-span-12 flex justify-end mt-1">
                            <button type="submit" class="btn btn-primary-custom w-full sm:w-auto px-6 py-3"><i class="bi bi-airplane-engines-fill me-2"></i>Submit Booking Request</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- HOTEL Tab Content -->
            <div class="search-tab-content" id="hotel-tab-content">
                <form id="search-hotel-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 lg:gap-4">
                        <div class="sm:col-span-2 lg:col-span-4">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-building-fill-add me-1"></i>Destination City / Hotel Name</label>
                                <input type="text" name="destination" class="form-control form-control-custom w-full" placeholder="Where do you want to stay?" required>
                            </div>
                        </div>
                        <div class="lg:col-span-2">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-calendar-check me-1"></i>Check-In</label>
                                <input type="date" name="check_in" class="form-control form-control-custom w-full" required>
                            </div>
                        </div>
                        <div class="lg:col-span-2">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-calendar-x me-1"></i>Check-Out</label>
                                <input type="date" name="check_out" class="form-control form-control-custom w-full" required>
                            </div>
                        </div>
                        <div class="lg:col-span-2">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-people-fill me-1"></i>Guests</label>
                                <input type="number" name="guests" class="form-control form-control-custom w-full" min="1" value="1" required>
                            </div>
                        </div>
                        <div class="lg:col-span-2">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-door-closed me-1"></i>Rooms</label>
                                <input type="number" name="rooms" class="form-control form-control-custom w-full" min="1" value="1" required>
                            </div>
                        </div>
                        <div class="lg:col-span-6">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-person me-1"></i>Full Name</label>
                                <input type="text" name="full_name" class="form-control form-control-custom w-full" placeholder="Enter Full Name" required>
                            </div>
                        </div>
                        <div class="lg:col-span-6">
                            <div class="form-group-custom mb-0">
                                <label><i class="bi bi-telephone me-1"></i>Phone (WhatsApp)</label>
                                <input type="tel" name="phone" class="form-control form-control-custom w-full" placeholder="Enter WhatsApp Number" required>
                            </div>
                        </div>
                        <input type="hidden" name="email" value="customer@aerovisa.com">
                        <div class="sm:col-span-2 lg:col-span-12 flex justify-end mt-1">
                            <button type="submit" class="btn btn-primary-custom w-full sm:w-auto px-6 py-3"><i class="bi bi-building-check me-2"></i>Send Booking Request</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- 2.5. About Company Promo Section -->
<?php
$promo_ads = $about_ads;
$promo_id = 'about-promotions';
$promo_section_classes = 'bg-white border-bottom';
require __DIR__ . '/includes/promo_section.php';
?>

<!-- 3. Popular VISA Destinations -->
<section class="section-padding bg-soft">
    <div class="container px-3 sm:px-4">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 section-title-wrapper">
            <div>
                <span class="section-subtitle">Top Destinations</span>
                <h2 class="section-title text-2xl sm:text-3xl lg:text-4xl mb-0">Popular VISA Services
                    <span class="plane-container hidden sm:inline-block"><i class="bi bi-airplane-fill plane-icon"></i></span>
                </h2>
            </div>
            <div>
                <a href="visa" class="btn btn-secondary-custom inline-flex items-center">View All Countries<i class="bi bi-arrow-right ms-2"></i></a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 lg:gap-6">
            <?php if (!empty($popular_visas)): ?>
                <?php foreach ($popular_visas as $visa): ?>
                    <div class="h-full">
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
                                <h3 class="country-card-title text-lg sm:text-xl"><?php echo clean($visa['country_name']); ?> VISA</h3>
                                <p class="text-muted small mb-0"><i class="bi bi-clock me-1"></i>Processing: <strong><?php echo clean($visa['processing_time']); ?></strong></p>
                                
                                <div class="country-card-meta mt-auto gap-2 flex-wrap">
                                    <div class="country-card-price">
                                        <span>Starts from</span>
                                        $<?php echo number_format($visa['price'], 2); ?>
                                    </div>
                                    <a href="visa-details/<?php echo $visa['id']; ?>" class="btn btn-primary-custom px-3 py-2 btn-sm text-white">Apply Now <span class="visually-hidden">for <?php echo clean($visa['country_name']); ?> VISA</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center">
                    <p class="text-muted">No active VISA packages found. Please initialize settings or add packages in the Admin Panel.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 3.5. Visa Services Promo Section -->
<?php
$promo_ads = $visa_ads;
$promo_id = 'visa-promotions';
$promo_section_classes = 'bg-white border-bottom';
require __DIR__ . '/includes/promo_section.php';
?>

<!-- 4. Flight Deals Section -->
<section class="section-padding">
    <div class="container px-3 sm:px-4">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 section-title-wrapper">
            <div>
                <span class="section-subtitle">Exquisite Routes</span>
                <h2 class="section-title text-2xl sm:text-3xl lg:text-4xl mb-0">Latest Flight Deals</h2>
            </div>
            <div>
                <a href="flight" class="btn btn-secondary-custom inline-flex items-center">Custom Flight Reservation<i class="bi bi-airplane ms-2"></i></a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 lg:gap-6">
            <?php if (!empty($popular_flights)): ?>
                <?php foreach ($popular_flights as $flight): ?>
                    <!-- Flight Deal -->
                    <div class="h-full">
                        <div class="flight-card h-full flex flex-col justify-between p-4 sm:p-5 lg:p-6">
                            <div class="flex justify-between items-center gap-2 mb-4">
                                <div class="min-w-0 flex items-center">
                                    <span class="fw-bold text-dark text-sm sm:text-base truncate"><i class="bi bi-airplane me-1.5 text-primary-color"></i><?php echo clean($flight['airline_name']); ?></span>
                                </div>
                                <span class="badge bg-green text-dark rounded-sm px-2.5 py-1 text-xs shrink-0"><?php echo clean($flight['cabin_class']); ?></span>
                            </div>
                            <div class="flex justify-between items-center gap-2 mb-3">
                                <div class="min-w-0">
                                    <h3 class="mb-0.5 fw-bold text-lg sm:text-xl"><?php echo clean($flight['departure_code']); ?></h3>
                                    <small class="text-muted text-uppercase text-xs block truncate max-w-[100px] sm:max-w-[120px]"><?php echo clean($flight['departure_airport']); ?></small>
                                </div>
                                <div class="text-center px-2 flex-grow min-w-[70px] relative">
                                    <span class="text-muted text-[11px] block mb-1"><?php echo clean($flight['stops']); ?></span>
                                    <hr class="m-0" style="border-top: 2px dashed var(--border-color); opacity: 1;">
                                    <i class="bi bi-airplane-fill text-primary-color text-xs" style="position: relative; top: -10px;"></i>
                                </div>
                                <div class="text-end min-w-0">
                                    <h3 class="mb-0.5 fw-bold text-lg sm:text-xl"><?php echo clean($flight['destination_code']); ?></h3>
                                    <small class="text-muted text-uppercase text-xs block truncate max-w-[100px] sm:max-w-[120px]"><?php echo clean($flight['destination_airport']); ?></small>
                                </div>
                            </div>
                            <div class="flex justify-between items-center gap-2 pt-3 border-top">
                                <span class="text-muted text-xs">
                                    <i class="bi bi-check-circle me-1 text-success"></i><?php echo clean($flight['baggage_info']); ?>
                                </span>
                                <div class="text-end shrink-0">
                                    <span class="d-block text-muted text-[11px]">Starting from</span>
                                    <span class="fw-bold text-lg text-primary-color">$<?php echo number_format($flight['price']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-5">
                    <p class="text-muted">No active flight deals found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 4.5. Flight Deals Promo Section -->
<?php
$promo_ads = $flight_ads;
$promo_id = 'flight-promotions';
$promo_section_classes = 'bg-white border-bottom';
require __DIR__ . '/includes/promo_section.php';
?>

<!-- 5. Hotel Deals Section -->
<section class="section-padding bg-soft">
    <div class="container px-3 sm:px-4">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 section-title-wrapper">
            <div>
                <span class="section-subtitle">Luxury Stay</span>
                <h2 class="section-title text-2xl sm:text-3xl lg:text-4xl mb-0">Popular Hotels & Resorts</h2>
            </div>
            <div>
                <a href="hotel" class="btn btn-secondary-custom inline-flex items-center">Custom Hotel Inquiry<i class="bi bi-building ms-2"></i></a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 lg:gap-6">
            <?php if (!empty($popular_hotels)): ?>
                <?php foreach ($popular_hotels as $hotel): ?>
                    <div class="h-full">
                        <div class="hotel-card flex flex-col">
                            <div class="hotel-img-wrapper">
                                <?php if (!empty($hotel['featured_image'])): ?>
                                    <?php 
                                    $img_url = (strpos($hotel['featured_image'], 'http') === 0) ? $hotel['featured_image'] : BASE_URL . clean($hotel['featured_image']); 
                                    ?>
                                    <img src="<?php echo $img_url; ?>" class="hotel-img" alt="<?php echo clean($hotel['hotel_name']); ?>" width="360" height="200" style="object-fit: cover; height: 200px; width: 100%;" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80';">
                                <?php else: ?>
                                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80" class="hotel-img" alt="<?php echo clean($hotel['hotel_name']); ?>" width="360" height="200" style="object-fit: cover; height: 200px; width: 100%;" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80';">
                                <?php endif; ?>
                                <div class="hotel-rating"><i class="bi bi-star-fill me-1"></i><?php echo number_format($hotel['rating'], 1); ?></div>
                            </div>
                            <div class="country-card-content flex flex-col flex-grow p-4 sm:p-5 lg:p-6">
                                <h3 class="country-card-title text-lg sm:text-xl mb-2"><?php echo clean($hotel['hotel_name']); ?></h3>
                                <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i><?php echo clean($hotel['location']); ?></p>
                                <div class="country-card-meta mt-auto gap-2 flex-wrap">
                                    <div class="country-card-price">
                                        <span>Per Night</span>
                                        $<?php echo number_format($hotel['price'], 2); ?> 
                                    </div>
                                    <a href="hotel" class="btn btn-primary-custom btn-sm px-3 py-2 text-white">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-5">
                    <p class="text-muted mb-0">No active hotel deals configured. Please add some via the Admin Panel.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 6. Why Choose Us -->
<section id="why-choose-us" class="section-padding">
    <div class="container px-3 sm:px-4">
        <div class="text-center section-title-wrapper">
            <span class="section-subtitle">Excellence Standards</span>
            <h2 class="section-title text-2xl sm:text-3xl lg:text-4xl">Why Choose <?php echo clean($site_name); ?></h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 lg:gap-6">
            <!-- Best Airfare Deals -->
            <div class="h-full">
                <div class="feature-card text-center p-6 sm:p-8">
                    <div class="feature-icon-wrapper mx-auto">
                        <i class="bi bi-tags"></i>
                    </div>
                    <h4 class="fw-semibold mb-3 text-lg">Best Airfare Deals</h4>
                    <p class="text-muted small mb-0">Exclusive access to consolidated tariffs and promotional pricing for flights globally.</p>
                </div>
            </div>
            <!-- Multi-Class Booking Options -->
            <div class="h-full">
                <div class="feature-card text-center p-6 sm:p-8">
                    <div class="feature-icon-wrapper mx-auto">
                        <i class="bi bi-stars"></i>
                    </div>
                    <h4 class="fw-semibold mb-3 text-lg">Multi-Class Booking</h4>
                    <p class="text-muted small mb-0">Comprehensive reservations for First Class, Business Class, and Economy Class arrangements.</p>
                </div>
            </div>
            <!-- Global Airline Connectivity -->
            <div class="h-full">
                <div class="feature-card text-center p-6 sm:p-8">
                    <div class="feature-icon-wrapper mx-auto">
                        <i class="bi bi-globe"></i>
                    </div>
                    <h4 class="fw-semibold mb-3 text-lg">900+ Airlines Worldwide</h4>
                    <p class="text-muted small mb-0">Seamless connectivity across 900+ airlines, reaching over 70+ countries around the globe.</p>
                </div>
            </div>
            <!-- Domestic & International Ticketing -->
            <div class="h-full">
                <div class="feature-card text-center p-6 sm:p-8">
                    <div class="feature-icon-wrapper mx-auto">
                        <i class="bi bi-ticket-perforated"></i>
                    </div>
                    <h4 class="fw-semibold mb-3 text-lg">Global & Domestic Ticketing</h4>
                    <p class="text-muted small mb-0">Verifiable local and international ticketing options with flexible routes and prompt clearance.</p>
                </div>
            </div>
            <!-- Professional Customer Support -->
            <div class="h-full">
                <div class="feature-card text-center p-6 sm:p-8">
                    <div class="feature-icon-wrapper mx-auto">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h4 class="fw-semibold mb-3 text-lg">Professional Customer Support</h4>
                    <p class="text-muted small mb-0">Round-the-clock dedicated assistance from experienced agents to navigate your transit smoothly.</p>
                </div>
            </div>
            <!-- Secure & Reliable Booking Process -->
            <div class="h-full">
                <div class="feature-card text-center p-6 sm:p-8">
                    <div class="feature-icon-wrapper mx-auto">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4 class="fw-semibold mb-3 text-lg">Secure & Reliable Booking</h4>
                    <p class="text-muted small mb-0">State-of-the-art encryption protocols to safeguard all client details and payment processes.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mt-8 sm:mt-10">
            <div class="p-4 sm:p-6 bg-soft border text-center rounded-2xl">
                <h3 class="fw-bold text-primary-color text-2xl sm:text-4xl mb-1 sm:mb-2">15k+</h3>
                <span class="text-dark fw-bold text-xs sm:text-sm">Visas Approved</span>
            </div>
            <div class="p-4 sm:p-6 bg-soft border text-center rounded-2xl">
                <h3 class="fw-bold text-primary-color text-2xl sm:text-4xl mb-1 sm:mb-2">98%</h3>
                <span class="text-dark fw-bold text-xs sm:text-sm">Success Rate</span>
            </div>
            <div class="p-4 sm:p-6 bg-soft border text-center rounded-2xl">
                <h3 class="fw-bold text-primary-color text-2xl sm:text-4xl mb-1 sm:mb-2">120+</h3>
                <span class="text-dark fw-bold text-xs sm:text-sm">Destinations</span>
            </div>
            <div class="p-4 sm:p-6 bg-soft border text-center rounded-2xl">
                <h3 class="fw-bold text-primary-color text-2xl sm:text-4xl mb-1 sm:mb-2">24/7</h3>
                <span class="text-dark fw-bold text-xs sm:text-sm">Support Teams</span>
            </div>
        </div>
    </div>
</section>

<!-- 6.5. Company Ads Section -->
<?php
$promo_ads = $company_ads;
$promo_id = 'company-promotions';
$promo_section_classes = 'bg-soft border-top border-bottom';
require __DIR__ . '/includes/promo_section.php';
?>

<!-- 7. Services Section -->
<section class="section-padding bg-green">
    <div class="container px-3 sm:px-4">
        <div class="text-center section-title-wrapper">
            <span class="section-subtitle">Comprehensive Offerings</span>
            <h2 class="section-title text-2xl sm:text-3xl lg:text-4xl">Professional Service Catalogue</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 lg:gap-6">
            <div class="h-full">
                <div class="service-box p-5 sm:p-7">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-backpack text-primary-color fs-2 me-3"></i>
                        <h4 class="fw-semibold mb-0 fs-5">Tourist VISA Services</h4>
                    </div>
                    <p class="text-muted small mb-0">Personalized mapping, itinerary preparation, hotel voucher issuing, and visa file formulation for globetrotters.</p>
                </div>
            </div>
            <div class="h-full">
                <div class="service-box p-5 sm:p-7">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-mortarboard text-primary-color fs-2 me-3"></i>
                        <h4 class="fw-semibold mb-0 fs-5">Student VISA Consultation</h4>
                    </div>
                    <p class="text-muted small mb-0">University application checklists, statement of purpose curation, bank statement verification, and interview drills.</p>
                </div>
            </div>
            <div class="h-full">
                <div class="service-box p-5 sm:p-7">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-briefcase text-primary-color fs-2 me-3"></i>
                        <h4 class="fw-semibold mb-0 fs-5">Work Permit Processing</h4>
                    </div>
                    <p class="text-muted small mb-0">Corporate immigration consultancy, labor market impact verification mapping, and direct visa processing.</p>
                </div>
            </div>
            <div class="h-full">
                <div class="service-box p-5 sm:p-7">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-moon-stars text-primary-color fs-2 me-3"></i>
                        <h4 class="fw-semibold mb-0 fs-5">Umrah Holy Pilgrimage</h4>
                    </div>
                    <p class="text-muted small mb-0">Fully managed packages, immediate visa processing, premium hotel arrangements in Makkah & Madinah.</p>
                </div>
            </div>
            <div class="h-full">
                <div class="service-box p-5 sm:p-7">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-ticket-perforated text-primary-color fs-2 me-3"></i>
                        <h4 class="fw-semibold mb-0 fs-5">Global Flight Reservations</h4>
                    </div>
                    <p class="text-muted small mb-0">Best route configurations across 100+ standard airlines with prompt ticket issue options and seating priorities.</p>
                </div>
            </div>
            <div class="h-full">
                <div class="service-box p-5 sm:p-7">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-houses text-primary-color fs-2 me-3"></i>
                        <h4 class="fw-semibold mb-0 fs-5">Luxury Hotel Bookings</h4>
                    </div>
                    <p class="text-muted small mb-0">Direct tie-ups with premium 5-star properties, luxury resorts, boutique villas, and corporate lodging suites.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Customer Reviews Slider -->
<section class="section-padding">
    <div class="container">
        <div class="text-center section-title-wrapper">
            <span class="section-subtitle">Client Testimonials</span>
            <h2 class="section-title">What Premium Travelers Say</h2>
        </div>

        <?php
        $bengali_reviews = [
            [
                'stars' => 5,
                'text' => 'আমার কানাডার স্টুডেন্ট ভিসা প্রসেসিং এতো স্মুথ হবে ভাবিনি! {site_name} made the document mapping so easy. Highly recommended to everyone!',
                'name' => 'Tariqul Islam',
                'gender' => 'male',
                'role' => 'Student, University of Toronto'
            ],
            [
                'stars' => 4.5,
                'text' => 'Their Schengen visa consultation is top-notch. খুবই সহজভাবে আমাকে সাহায্য করেছেন তারা। Got my French visa in 12 days!',
                'name' => 'Priyanka Rani Das',
                'gender' => 'female',
                'role' => 'Software Engineer, Brain Station 23'
            ],
            [
                'stars' => 5,
                'text' => 'UK visa processing was fast and reliable. খুব চমৎকার সার্ভিস ছিল। Staff behaves very professionally and explains every detail.',
                'name' => 'Tithi Chakraborty',
                'gender' => 'male',
                'role' => 'Business Analyst, HSBC'
            ],
            [
                'stars' => 4,
                'text' => 'Hotel bookings and flight itineraries were perfect for my Thailand tour. থাইল্যান্ড ভিসা পেতে কোনো ঝামেলাই পোহাতে হয়নি। Thanks {site_name}!',
                'name' => 'Ritam Saha',
                'gender' => 'female',
                'role' => 'Travel Enthusiast'
            ],
            [
                'stars' => 4.5,
                'text' => 'Fast service and transparent communication. দুবাই ট্যুরিস্ট ভিসামাত্র ৫ দিনেই চলে আসলো! Very satisfied with the response and updates.',
                'name' => 'Debashis Ray',
                'gender' => 'male',
                'role' => 'Freelance Graphic Designer'
            ],
            [
                'stars' => 4,
                'text' => 'Very helpful group of people. ওমরাহ ভিসার পুরো প্রসেসটা ওনারা খুব যত্ন সহকারে করে দিয়েছেন। Had a peaceful trip. 4.8 stars out of 5!',
                'name' => 'Md. Arif Hossain',
                'gender' => 'male',
                'role' => 'Senior Executive, Grameenphone'
            ],
            [
                'stars' => 5,
                'text' => 'Highly professional consulting. অস্ট্রেলিয়ার ট্যুরিস্ট ভিসা নিয়ে চিন্তায় ছিলাম, কিন্তু ওনাদের ড্রাফটিং ছিল নিখুঁত। Got my visa granted smoothly.',
                'name' => 'Keya Chakma',
                'gender' => 'female',
                'role' => 'Researcher, icddr,b'
            ],
            [
                'stars' => 5,
                'text' => 'Outstanding support for flight booking and visa processing. সিঙ্গাপুরের মাল্টিপল এন্ট্রি ভিসা খুব সহজে পেলাম। Strongly recommended to all travelers.',
                'name' => 'Rafiqul Bari',
                'gender' => 'male',
                'role' => 'Corporate Client'
            ],
            [
                'stars' => 4.5,
                'text' => 'The team is extremely helpful. তারা ভিসার পেপারস রেডি করার পাশাপাশি হোটেল কনফার্মেশনও করে দিয়েছিল। Superb experience altogether!',
                'name' => 'Sumaiya Rahman',
                'gender' => 'female',
                'role' => 'Associate Professor, DU'
            ],
            [
                'stars' => 4,
                'text' => '{site_name} is really reliable for visa consulting. ইউরোপ ট্যুরের চমৎকার প্ল্যান বানিয়ে দিয়েছেন ওনারা। Will use their services again next time.',
                'name' => 'Imran Hossain',
                'gender' => 'male',
                'role' => 'Entrepreneur'
            ],
            [
                'stars' => 4.5,
                'text' => 'মালয়েশিয়ার ভিসা ইজি প্রোসেস। Very nice feedback and support. They provide excellent services.',
                'name' => 'Sangita Tripura',
                'gender' => 'female',
                'role' => 'Content Creator'
            ],
            [
                'stars' => 5,
                'text' => 'Simply the best travel agency in Dhaka. ওনাদের সার্ভিস চার্জ রিজনেবল এবং কাজের মান অনেক প্রিমিয়াম। Fully satisfied with the team!',
                'name' => 'Zeeshan Ahmed',
                'gender' => 'male',
                'role' => 'Tech Lead, Pathao'
            ],
            [
                'stars' => 5,
                'text' => 'জাপান ভিসার ফুল প্রসেস ওনারা হ্যান্ডেল করেছেন। They compiled all requirements flawlessly. Finally visiting Tokyo next week!',
                'name' => 'Nusrat Jahan',
                'gender' => 'female',
                'role' => 'Architect'
            ],
            [
                'stars' => 4,
                'text' => 'Good service with clear instructions on Schengen requirements. ডকুমেন্টস সাবমিট করার পর কোনো এক্সট্রা ঝামেলা হয়নি। Recommended for anyone.',
                'name' => 'Sayan Chakraborty',
                'gender' => 'male',
                'role' => 'Finance Manager, Unilever'
            ],
            [
                'stars' => 4.5,
                'text' => '{site_name}-র গাইডলাইন অনুযায়ী কাগজপত্র জমা দিয়ে খুব জলদি থাইল্যান্ডের ভিসা পেয়ে গেলাম। Very friendly customer care support indeed!',
                'name' => 'Moumita Sarkar',
                'gender' => 'female',
                'role' => 'HR Executive, bKash'
            ],
            [
                'stars' => 5,
                'text' => 'Their premium private class booking and visa assistance is outstanding. ফ্লাইটের সব তথ্য একদম সময়মতো কনফার্ম করে দিয়েছিলেন ওনারা।',
                'name' => 'Syed Farhan Ali',
                'gender' => 'male',
                'role' => 'Managing Director, Apex Group'
            ],
            [
                'stars' => 4.5,
                'text' => 'ইউএস ট্যুরিস্ট ভিসার (B1/B2) ইন্টারভিউ প্রিপারেশন সেশনটা অসাধারণ ছিল। It built my confidence. Thank you {site_name} team for the support!',
                'name' => 'Anik Kumar Das',
                'gender' => 'male',
                'role' => 'Doctor, BSMMU'
            ],
            [
                'stars' => 5,
                'text' => 'Great customer service. ওনারা ভিসার ফর্ম থেকে শুরু করে ইনভাইটেশন সব সুন্দরভাবে সাজিয়ে দেন। I will definitely recommend them to my family.',
                'name' => 'Subhajit Roy',
                'gender' => 'male',
                'role' => 'Senior Officer, BRAC Bank'
            ],
            [
                'stars' => 4,
                'text' => 'Very smooth processing. আমার ভুটান এবং নেপাল ট্যুরের ফ্লাইট বুকিং ও হোটেল ওনারাই ম্যানেজ করেছেন। Overall great experience and friendly staffs.',
                'name' => 'Trisha Paul',
                'gender' => 'female',
                'role' => 'Banker'
            ],
            [
                'stars' => 4.5,
                'text' => 'আমার কানাডার ভিজিটর ভিসা প্রোসেস করতে হেল্প করার জন্য অনেক ধন্যবাদ! {site_name} team handled every small detail with care.',
                'name' => 'Moumita Paul',
                'gender' => 'female',
                'role' => 'Senior Executive, Daraz'
            ]
        ];
        ?>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div id="reviewCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php foreach ($bengali_reviews as $index => $rev): ?>
                            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                <div class="testimonial-card text-center">
                                    <div class="stars-rating mb-3">
                                        <?php 
                                        $rating = $rev['stars'];
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($rating >= $i) {
                                                echo '<i class="bi bi-star-fill"></i> ';
                                            } elseif ($rating > ($i - 1) && $rating < $i) {
                                                echo '<i class="bi bi-star-half"></i> ';
                                            } else {
                                                echo '<i class="bi bi-star"></i> ';
                                            }
                                        }
                                        ?>
                                    </div>
                                    <p class="testimonial-text">"<?php echo clean(str_replace('{site_name}', "'" . $site_name . "'", $rev['text'])); ?>"</p>
                                    <div class="testimonial-user justify-content-center">
                                        <img src="<?php echo BASE_URL; ?>assets/images/<?php echo ($rev['gender'] === 'male') ? 'Male.png' : 'female.png'; ?>" class="testimonial-avatar" alt="<?php echo clean($rev['name']); ?>" width="50" height="50">
                                        <div class="text-start">
                                            <h5 class="testimonial-user-name"><?php echo clean($rev['name']); ?></h5>
                                            <span class="testimonial-user-role"><?php echo clean($rev['role']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Carousel controls -->
                    <div class="text-center mt-3">
                        <button class="btn btn-outline-dark btn-sm rounded-circle p-2 px-3 me-2" type="button" data-bs-target="#reviewCarousel" data-bs-slide="prev">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button class="btn btn-outline-dark btn-sm rounded-circle p-2 px-3" type="button" data-bs-target="#reviewCarousel" data-bs-slide="next">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8.5. FAQ Homepage Section -->
<section id="homepage-faq" class="section-padding border-top bg-white">
    <div class="container px-3 sm:px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <!-- Left Column: Title & Link -->
            <div class="lg:col-span-5">
                <span class="section-subtitle">FAQ Section</span>
                <h2 class="section-title text-start text-2xl sm:text-3xl lg:text-4xl mb-4">Frequently Asked Questions</h2>
                <p class="text-muted lh-lg mb-4">Got queries regarding visa documents, flight timelines, or booking cancellations? Here are quick responses to some of our most common client inquiries.</p>
                <a href="faq" class="btn btn-primary-custom px-5 py-3 text-white inline-flex items-center" style="border-radius: var(--border-radius-md);"><i class="bi bi-question-circle me-2"></i>View All FAQs</a>
            </div>
            <!-- Right Column: Accordion -->
            <div class="lg:col-span-7">
                <div class="accordion faq-accordion" id="homeFaqAccordion">
                    <?php
                    $home_faqs = [
                        [
                            'q' => 'Do you guarantee visa approval?',
                            'a' => 'No agency can guarantee visa approval, as the decision rests solely with the immigration officers of the respective embassy or consulate. Our role is to optimize your documentation, file representation, and schedules to maximize approval possibilities.'
                        ],
                        [
                            'q' => 'Do I need to supply original bank statements?',
                            'a' => 'Yes. Consulates and embassies standardly demand original paper bank statements with original bank ink stamps and signatures. Scanned copies are only permitted for digital application portals (e.g. Canadian or UK portals).'
                        ],
                        [
                            'q' => 'Can I apply for a visa with a blank passport?',
                            'a' => 'Yes, you can apply for visas (like Thailand, Malaysia, or Egypt) with a blank passport. However, for countries like Schengen, UK, USA, or Canada, having a positive travel history (visiting other countries first) significantly improves your chances of approval.'
                        ],
                        [
                            'q' => 'Can I change or cancel my flights after ticket issue?',
                            'a' => 'Cancellation and modification parameters depend on the airline\'s fare rules (e.g., promo vs flex fares). Airlines charge modification penalties, and our agency charges a standard coordination fee for executing changes.'
                        ],
                        [
                            'q' => 'What is a "dummy booking" for visa applications?',
                            'a' => 'A dummy booking is a flight itinerary and hotel reservation held temporarily without full payment. Most embassies require these tentative bookings to verify your travel dates and stay arrangements. We provide verifiable flight and hotel itineraries for your visa file.'
                        ]
                    ];
                    foreach ($home_faqs as $index => $item):
                        $show_class = ($index === 0) ? 'show' : '';
                        $collapsed_class = ($index === 0) ? '' : 'collapsed';
                        $aria_expanded = ($index === 0) ? 'true' : 'false';
                    ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="homeFaqHead-<?php echo $index; ?>">
                                <button class="accordion-button <?php echo $collapsed_class; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaqCollapse-<?php echo $index; ?>" aria-expanded="<?php echo $aria_expanded; ?>" aria-controls="homeFaqCollapse-<?php echo $index; ?>">
                                    <?php echo clean($item['q']); ?>
                                </button>
                            </h3>
                            <div id="homeFaqCollapse-<?php echo $index; ?>" class="accordion-collapse collapse <?php echo $show_class; ?>" aria-labelledby="homeFaqHead-<?php echo $index; ?>" data-bs-parent="#homeFaqAccordion">
                                <div class="accordion-body">
                                    <?php echo clean($item['a']); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. Latest Blogs -->
<section class="section-padding bg-soft">
    <div class="container px-3 sm:px-4">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 section-title-wrapper">
            <div>
                <span class="section-subtitle">Travel Chronicles</span>
                <h2 class="section-title text-2xl sm:text-3xl lg:text-4xl mb-0">Latest Articles & Insights</h2>
            </div>
            <div>
                <a href="blog" class="btn btn-secondary-custom inline-flex items-center">View All Posts<i class="bi bi-journal-text ms-2"></i></a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 lg:gap-6">
            <?php if (!empty($latest_blogs)): ?>
                <?php foreach ($latest_blogs as $blog): ?>
                    <div class="h-full">
                        <div class="blog-card flex flex-col">
                            <div class="blog-card-img-wrapper">
                                <?php if (!empty($blog['featured_image']) && file_exists(__DIR__ . '/' . $blog['featured_image'])): ?>
                                    <img src="<?php echo clean($blog['featured_image']); ?>" class="blog-card-img" alt="<?php echo clean($blog['title']); ?>" width="360" height="220">
                                <?php else: ?>
                                    <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=600&q=80" class="blog-card-img" alt="<?php echo clean($blog['title']); ?>" width="360" height="220">
                                <?php endif; ?>
                            </div>
                            <div class="blog-card-content flex flex-col flex-grow p-4 sm:p-5 lg:p-6">
                                <span class="blog-date"><i class="bi bi-calendar3 me-1"></i><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
                                <h3 class="blog-title fw-bold text-lg sm:text-xl">
                                    <a href="blog/<?php echo clean($blog['slug']); ?>"><?php echo clean($blog['title']); ?></a>
                                </h3>
                                <p class="text-muted small mb-4"><?php echo substr(strip_tags($blog['content']), 0, 110) . '...'; ?></p>
                                <a href="blog/<?php echo clean($blog['slug']); ?>" class="text-primary-color fw-semibold small mt-auto">Read More <span class="visually-hidden">about <?php echo clean($blog['title']); ?></span> <i class="bi bi-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Standard Fallback Cards -->
                <div class="h-full">
                    <div class="blog-card flex flex-col">
                        <div class="blog-card-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1506012787146-f92b2d7d6d96?auto=format&fit=crop&w=600&q=80" class="blog-card-img" alt="UK Visa" width="360" height="220">
                        </div>
                        <div class="blog-card-content flex flex-col flex-grow p-4 sm:p-5 lg:p-6">
                            <span class="blog-date"><i class="bi bi-calendar3 me-1"></i>Jun 01, 2026</span>
                            <h3 class="blog-title fw-bold text-lg sm:text-xl">
                                <a href="blog/ultimate-uk-visa-guide">Ultimate UK VISA Guide: Avoid Common Rejections</a>
                            </h3>
                            <p class="text-muted small mb-4">Learn the core checklist of documents and financial statements required for UK tourist visas.</p>
                            <a href="blog/ultimate-uk-visa-guide" class="text-primary-color fw-semibold small mt-auto">Read More <span class="visually-hidden">about Ultimate UK Visa Guide</span> <i class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- 11. CTA Section -->
<section class="py-10 sm:py-14 text-white" style="background-color: var(--dark);">
    <div class="container px-3 sm:px-4 text-center py-2">
        <h2 class="fw-bold text-2xl sm:text-3xl lg:text-4xl mb-3 text-white">Plan Your Next Voyage With Experts</h2>
        <p class="text-secondary mb-6 mx-auto text-sm sm:text-base max-w-xl">Get absolute clarity on visa documentations, itinerary mapping, and airline configurations. Direct chat support available instantly.</p>
        <div class="flex flex-col sm:flex-row justify-center items-stretch sm:items-center gap-3">
            <a href="https://api.whatsapp.com/send?phone=<?php echo clean($whatsapp_phone); ?>&text=Hi%20there,%20I'd%20like%20to%20consult%20an%20expert%20for%20a%20VISA%20application." target="_blank" class="btn btn-success px-6 py-3" style="background-color: #25d366; border: none; border-radius: var(--border-radius-md); font-weight: 500;">
                <i class="bi bi-whatsapp me-2"></i>Talk With Expert
            </a>
            <a href="contact" class="btn btn-outline-light px-6 py-3" style="border-radius: var(--border-radius-md);">Contact Office</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
