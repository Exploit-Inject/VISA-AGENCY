<?php
/**
 * Hotel Booking Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
$page_title = "Book Hotels";
$active_page = "hotel";

require_once __DIR__ . '/includes/header.php';

// Fetch all active hotels for listing
try {
    $hotel_stmt = $pdo->query("SELECT * FROM hotels WHERE status = 'Active' ORDER BY hotel_name ASC");
    $hotels_list = $hotel_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch hotels: " . $e->getMessage());
    $hotels_list = [];
}
?>

<!-- Header Banner -->
<section class="py-8 sm:py-12 lg:py-14 text-center bg-soft border-bottom">
    <div class="container px-3 sm:px-4 py-2">
        <span class="text-primary-color uppercase fw-bold small tracking-widest d-block mb-2">Accommodations</span>
        <h1 class="fw-bold text-2xl sm:text-4xl lg:text-5xl mb-3">Premium Hotel Booking Inquiry</h1>
        <p class="text-muted max-w-lg mx-auto mb-0 text-sm sm:text-base">Search and request curated 5-star properties, wilderness resorts, and corporate suites globally.</p>
    </div>
</section>

<!-- Booking & Listings Section -->
<section class="section-padding">
    <div class="container px-3 sm:px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            
            <!-- Left Column: Hotel Listings -->
            <div class="lg:col-span-7">
                <span class="badge bg-green text-dark px-3 py-2 rounded-pill mb-3 fw-semibold">Global Lodging Network</span>
                <h2 class="fw-bold text-xl sm:text-2xl lg:text-3xl mb-3">Select Premium Accommodation</h2>
                <p class="text-muted small mb-4">Click "Select Hotel" on any of our featured luxury stays to auto-fill the reservation request form.</p>
                
                <!-- Search & Filter Controls -->
                <div class="hotel-filter-container p-4">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                        <div class="sm:col-span-7">
                            <label for="hotel-search" class="form-label small fw-semibold text-muted">Search Hotel or Location</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" id="hotel-search" class="form-control border-start-0 ps-0" placeholder="e.g. Ritz-Carlton, Singapore, Giza...">
                            </div>
                        </div>
                        <div class="sm:col-span-5">
                            <label for="hotel-price-filter" class="form-label small fw-semibold text-muted">Price Range</label>
                            <select id="hotel-price-filter" class="form-select w-full">
                                <option value="">Any Budget</option>
                                <option value="0-300">Under $300 / Night</option>
                                <option value="300-600">$300 - $600 / Night</option>
                                <option value="600-1000">$600 - $1000 / Night</option>
                                <option value="1000-999999">$1000+ / Night</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="hotel-scroll-container flex flex-col gap-3">
                    <?php if (!empty($hotels_list)): ?>
                        <?php foreach ($hotels_list as $hotel): ?>
                            <?php 
                            $img_src = (strpos($hotel['featured_image'], 'http') === 0) ? $hotel['featured_image'] : BASE_URL . clean($hotel['featured_image']);
                            ?>
                            <div class="hotel-list-card flex flex-col sm:flex-row sm:items-center gap-3 p-3 sm:p-4" 
                                 data-name="<?php echo clean($hotel['hotel_name']); ?>" 
                                 data-location="<?php echo clean($hotel['location']); ?>" 
                                 data-price="<?php echo $hotel['price']; ?>"
                                 onclick="selectHotel('<?php echo addslashes(clean($hotel['hotel_name'])); ?>', this)">
                                <?php if (!empty($hotel['featured_image'])): ?>
                                    <img src="<?php echo $img_src; ?>" class="hotel-list-thumbnail w-full h-44 sm:w-24 sm:h-24 shrink-0" alt="<?php echo clean($hotel['hotel_name']); ?>" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=100&q=80';">
                                <?php else: ?>
                                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=100&q=80" class="hotel-list-thumbnail w-full h-44 sm:w-24 sm:h-24 shrink-0" alt="Default Hotel" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=100&q=80';">
                                <?php endif; ?>
                                
                                <div class="hotel-list-info min-w-0 w-full">
                                    <div class="flex justify-between items-start gap-2">
                                        <h4 class="fw-bold text-base mb-1 text-dark truncate"><?php echo clean($hotel['hotel_name']); ?></h4>
                                        <span class="text-warning small fw-bold shrink-0"><i class="bi bi-star-fill me-1"></i><?php echo number_format($hotel['rating'], 1); ?></span>
                                    </div>
                                    <p class="text-muted small mb-2 truncate"><i class="bi bi-geo-alt me-1"></i><?php echo clean($hotel['location']); ?></p>
                                    <div class="flex flex-wrap justify-between items-center gap-2">
                                        <span class="fw-bold text-primary-color">$<?php echo number_format($hotel['price'], 2); ?> <span class="text-muted small font-normal">/ Night</span></span>
                                        <button type="button" class="btn btn-primary-custom btn-sm btn-select-hotel text-white shrink-0">Select Hotel</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <!-- No search results notification (toggled via JS) -->
                        <div class="text-center py-5 d-none w-100" id="no-hotels-message">
                            <i class="bi bi-exclamation-circle-fill text-muted display-4 mb-3 d-block text-warning"></i>
                            <h3 class="fw-bold fs-5">No Matching Hotels</h3>
                            <p class="text-muted small">No hotels match your current search queries. Try adjusting your filters.</p>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No hotel packages currently available.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Booking Form -->
            <div class="lg:col-span-5">
                <div class="sticky-sidebar">
                    <div class="card border-0 shadow-lg p-4 sm:p-6" style="border-radius: var(--border-radius-md); border: 1px solid var(--border-color) !important;">
                    <div class="card-body p-1 sm:p-2">
                        <h2 class="fw-bold mb-2 text-xl sm:text-2xl">Hotel Reservation Form</h2>
                        <p class="text-muted small mb-4">Please fill in the fields below to submit your travel accommodation request.</p>
                        
                        <form id="hotel-booking-form">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            
                            <!-- Destination -->
                            <div class="form-group-custom mb-3">
                                <label><i class="bi bi-building-fill-add me-1"></i>Destination City / Hotel Name *</label>
                                <input type="text" name="destination" id="hotel-destination" class="form-control form-control-custom w-full" placeholder="e.g. Paris, France or Marina Bay Sands" required>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                <!-- Check-in -->
                                <div>
                                    <div class="form-group-custom mb-0">
                                        <label><i class="bi bi-calendar-check me-1"></i>Check-in Date *</label>
                                        <input type="date" name="check_in" class="form-control form-control-custom w-full" required>
                                    </div>
                                </div>
                                <!-- Check-out -->
                                <div>
                                    <div class="form-group-custom mb-0">
                                        <label><i class="bi bi-calendar-x me-1"></i>Check-out Date *</label>
                                        <input type="date" name="check_out" class="form-control form-control-custom w-full" required>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                <!-- Guests -->
                                <div>
                                    <div class="form-group-custom mb-0">
                                        <label><i class="bi bi-people-fill me-1"></i>Number of Guests *</label>
                                        <input type="number" name="guests" class="form-control form-control-custom w-full" min="1" value="1" required>
                                    </div>
                                </div>
                                <!-- Rooms -->
                                <div>
                                    <div class="form-group-custom mb-0">
                                        <label><i class="bi bi-door-closed me-1"></i>Number of Rooms *</label>
                                        <input type="number" name="rooms" class="form-control form-control-custom w-full" min="1" value="1" required>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4" style="border-top: 1px solid var(--border-color); opacity: 1;">

                            <!-- Personal Details -->
                            <div class="form-group-custom mb-3">
                                <label for="hotel-name">Your Full Name *</label>
                                <input type="text" class="form-control form-control-custom w-full" id="hotel-name" name="full_name" placeholder="John Doe" required>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                <div>
                                    <div class="form-group-custom mb-0">
                                        <label for="hotel-phone">WhatsApp Contact Number *</label>
                                        <input type="tel" class="form-control form-control-custom w-full" id="hotel-phone" name="phone" placeholder="e.g. +88017..." required>
                                    </div>
                                </div>
                                <div>
                                    <div class="form-group-custom mb-0">
                                        <label for="hotel-email">Email Address *</label>
                                        <input type="email" class="form-control form-control-custom w-full" id="hotel-email" name="email" placeholder="name@domain.com" required>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary-custom py-3 text-white">
                                    <i class="bi bi-building-check me-2"></i>Send Hotel Booking Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                </div> <!-- End sticky-sidebar -->
            </div>

        </div>
    </div>
</section>

<!-- Hotel Selection & Interactive Filtering Script -->
<script>
function selectHotel(hotelName, element) {
    // Fill the destination input field
    const destinationInput = document.getElementById('hotel-destination');
    if (destinationInput) {
        destinationInput.value = hotelName;
        // Trigger visual highlight or focus
        destinationInput.focus();
        destinationInput.classList.add('is-valid');
        setTimeout(() => {
            destinationInput.classList.remove('is-valid');
        }, 1500);
    }
    
    // Highlight the selected card
    const cards = document.querySelectorAll('.hotel-list-card');
    cards.forEach(card => card.classList.remove('selected-hotel'));
    if (element) {
        element.classList.add('selected-hotel');
    }
    
    // Scroll to the booking form on smaller viewports
    if (window.innerWidth < 992) {
        const formElement = document.getElementById('hotel-booking-form');
        if (formElement) {
            formElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
}

// Client-side real-time dynamic filtering
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('hotel-search');
    const priceFilter = document.getElementById('hotel-price-filter');
    const hotelCards = document.querySelectorAll('.hotel-list-card');
    const noHotelsMessage = document.getElementById('no-hotels-message');

    function filterHotels() {
        const query = searchInput.value.toLowerCase().trim();
        const priceRange = priceFilter.value;

        hotelCards.forEach(card => {
            const name = card.getAttribute('data-name').toLowerCase();
            const location = card.getAttribute('data-location').toLowerCase();
            const price = parseFloat(card.getAttribute('data-price'));

            const matchesSearch = name.includes(query) || location.includes(query);
            
            let matchesPrice = true;
            if (priceRange) {
                const [min, max] = priceRange.split('-').map(Number);
                matchesPrice = (price >= min && price <= max);
            }

            if (matchesSearch && matchesPrice) {
                card.classList.remove('d-none');
            } else {
                card.classList.add('d-none');
            }
        });

        const visibleCards = Array.from(hotelCards).filter(c => !c.classList.contains('d-none'));
        if (visibleCards.length === 0) {
            noHotelsMessage.classList.remove('d-none');
        } else {
            noHotelsMessage.classList.add('d-none');
        }
    }

    if (searchInput) searchInput.addEventListener('input', filterHotels);
    if (priceFilter) priceFilter.addEventListener('change', filterHotels);
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
