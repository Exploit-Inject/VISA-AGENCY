<?php
/**
 * Flight Booking Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
$page_title = "Book Flights";
$active_page = "flight";

require_once __DIR__ . '/includes/header.php';

// Fetch all active flights for listing
try {
    $flight_stmt = $pdo->query("SELECT * FROM flights WHERE status = 'Active' ORDER BY price ASC");
    $flights_list = $flight_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch flights: " . $e->getMessage());
    $flights_list = [];
}
?>

<!-- Header Banner -->
<section class="py-8 sm:py-12 lg:py-14 text-center bg-soft border-bottom">
    <div class="container px-3 sm:px-4 py-2">
        <span class="text-primary-color uppercase fw-bold small tracking-widest d-block mb-2">Aviation Ticketing</span>
        <h1 class="fw-bold text-2xl sm:text-4xl lg:text-5xl mb-3">Global Flight Booking Inquiry</h1>
        <p class="text-muted max-w-lg mx-auto mb-0 text-sm sm:text-base">Search and request premium business class or affordable economy itineraries across 100+ standard airlines.</p>
    </div>
</section>

<!-- Booking & Listings Section -->
<section class="section-padding">
    <div class="container px-3 sm:px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            
            <!-- Left Column: Flight Listings -->
            <div class="lg:col-span-7">
                <span class="badge bg-green text-dark px-3 py-2 rounded-pill mb-3 fw-semibold">Global Airline Partnerships</span>
                <h2 class="fw-bold text-xl sm:text-2xl lg:text-3xl mb-3">Select Flight Routes & Deals</h2>
                <p class="text-muted small mb-4">Click "Select Route" on any of our featured route deals below to auto-fill the flight booking reservation form.</p>
                
                <!-- Search & Filter Controls -->
                <div class="hotel-filter-container mb-4 p-4">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                        <div class="sm:col-span-7">
                            <label for="flight-search" class="form-label small fw-semibold text-muted">Search Route, City, or Airline</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" id="flight-search" class="form-control border-start-0 ps-0" placeholder="e.g. Qatar, London, Jeddah...">
                            </div>
                        </div>
                        <div class="sm:col-span-5">
                            <label for="flight-price-filter" class="form-label small fw-semibold text-muted">Price Range</label>
                            <select id="flight-price-filter" class="form-select w-full">
                                <option value="">Any Budget</option>
                                <option value="0-500">Under $500</option>
                                <option value="500-1000">$500 - $1000</option>
                                <option value="1000-1500">$1000 - $1500</option>
                                <option value="1500-999999">$1500 and above</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flight-scroll-container flex flex-col gap-3">
                    <?php if (!empty($flights_list)): ?>
                        <?php foreach ($flights_list as $flight): ?>
                            <div class="flight-list-card p-4 sm:p-5" 
                                 data-airline="<?php echo clean($flight['airline_name']); ?>" 
                                 data-cabin="<?php echo clean($flight['cabin_class']); ?>" 
                                 data-dep-code="<?php echo clean($flight['departure_code']); ?>" 
                                 data-dep-city="<?php echo clean($flight['departure_airport']); ?>" 
                                 data-dest-code="<?php echo clean($flight['destination_code']); ?>" 
                                 data-dest-city="<?php echo clean($flight['destination_airport']); ?>" 
                                 data-price="<?php echo $flight['price']; ?>"
                                 onclick="selectFlight('<?php echo addslashes(clean($flight['departure_airport'])) . ' (' . addslashes(clean($flight['departure_code'])) . ')'; ?>', '<?php echo addslashes(clean($flight['destination_airport'])) . ' (' . addslashes(clean($flight['destination_code'])) . ')'; ?>', '<?php echo addslashes(clean($flight['cabin_class'])); ?>', this)">
                                
                                <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                                    <div class="flex flex-wrap items-center gap-2 min-w-0">
                                        <span class="fw-bold text-dark text-sm sm:text-base"><i class="bi bi-airplane me-1.5 text-primary-color"></i><?php echo clean($flight['airline_name']); ?></span>
                                        <span class="badge bg-green text-dark rounded-sm px-2.5 py-0.5 text-xs"><?php echo clean($flight['cabin_class']); ?></span>
                                    </div>
                                    <span class="fw-bold text-primary-color text-lg sm:text-xl shrink-0">$<?php echo number_format($flight['price'], 2); ?></span>
                                </div>

                                <div class="flex justify-between items-center gap-2 mb-3">
                                    <div class="min-w-0">
                                        <h4 class="mb-0 fw-bold text-base sm:text-lg text-dark"><?php echo clean($flight['departure_code']); ?></h4>
                                        <small class="text-muted text-uppercase text-[11px] sm:text-xs block truncate max-w-[90px] sm:max-w-[140px]"><?php echo clean($flight['departure_airport']); ?></small>
                                    </div>
                                    <div class="text-center px-2 sm:px-4 flex-grow min-w-[70px] relative">
                                        <span class="text-muted text-[11px] block mb-1"><?php echo clean($flight['stops']); ?></span>
                                        <hr class="m-0" style="border-top: 2px dashed var(--border-color); opacity: 1;">
                                        <i class="bi bi-airplane-fill text-primary-color text-xs" style="position: relative; top: -10px;"></i>
                                    </div>
                                    <div class="text-end min-w-0">
                                        <h4 class="mb-0 fw-bold text-base sm:text-lg text-dark"><?php echo clean($flight['destination_code']); ?></h4>
                                        <small class="text-muted text-uppercase text-[11px] sm:text-xs block truncate max-w-[90px] sm:max-w-[140px]"><?php echo clean($flight['destination_airport']); ?></small>
                                    </div>
                                </div>

                                <div class="flex flex-wrap justify-between items-center gap-2 pt-2.5 border-top">
                                    <span class="text-muted text-xs"><i class="bi bi-check-circle-fill text-success me-1"></i><?php echo clean($flight['baggage_info']); ?></span>
                                    <button type="button" class="btn btn-primary-custom btn-sm btn-select-flight text-white shrink-0">Select Route</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <!-- No search results notification (toggled via JS) -->
                        <div class="text-center py-5 d-none w-100" id="no-flights-message">
                            <i class="bi bi-exclamation-circle-fill text-muted display-4 mb-3 d-block text-warning"></i>
                            <h3 class="fw-bold fs-5">No Matching Routes</h3>
                            <p class="text-muted small">No flight routes match your current search queries. Try adjusting your filters.</p>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No flight deals currently available.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Booking Form -->
            <div class="lg:col-span-5">
                <div class="sticky-sidebar">
                    <div class="card border-0 shadow-lg p-4 sm:p-6" style="border-radius: var(--border-radius-md); border: 1px solid var(--border-color) !important;">
                        <div class="card-body p-1 sm:p-2">
                            <h2 class="fw-bold mb-2 text-xl sm:text-2xl">Flight Booking Form</h2>
                            <p class="text-muted small mb-4">Please fill in the fields below to submit your flight itinerary query.</p>
                            
                            <form id="flight-booking-form">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                    <!-- From -->
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label><i class="bi bi-geo-alt-fill me-1"></i>From (City/Airport) *</label>
                                            <input type="text" name="departure_from" id="flight-departure" class="form-control form-control-custom w-full" placeholder="e.g. Dhaka (DAC)" required>
                                        </div>
                                    </div>
                                    <!-- To -->
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label><i class="bi bi-geo-fill me-1"></i>To (Destination) *</label>
                                            <input type="text" name="arrival_to" id="flight-arrival" class="form-control form-control-custom w-full" placeholder="e.g. London (LHR)" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                    <!-- Departure -->
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label><i class="bi bi-calendar-event me-1"></i>Departure Date *</label>
                                            <input type="date" name="departure_date" class="form-control form-control-custom w-full" required>
                                        </div>
                                    </div>
                                    <!-- Return -->
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label><i class="bi bi-calendar-event-fill me-1"></i>Return Date (Optional)</label>
                                            <input type="date" name="return_date" class="form-control form-control-custom w-full">
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                    <!-- Passengers -->
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label><i class="bi bi-people me-1"></i>Number of Passengers *</label>
                                            <input type="number" name="passengers" class="form-control form-control-custom w-full" min="1" value="1" required>
                                        </div>
                                    </div>
                                    <!-- Class -->
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label><i class="bi bi-stars me-1"></i>Class Preference *</label>
                                            <select name="cabin_class" id="flight-class" class="form-select form-control-custom w-full" required>
                                                <option value="Economy">Economy Class</option>
                                                <option value="Premium Economy">Premium Economy</option>
                                                <option value="Business">Business Class</option>
                                                <option value="First">First Class</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4" style="border-top: 1px solid var(--border-color); opacity: 1;">

                                <!-- Personal Details -->
                                <div class="form-group-custom mb-3">
                                    <label for="flight-name">Your Full Name *</label>
                                    <input type="text" class="form-control form-control-custom w-full" id="flight-name" name="full_name" placeholder="John Doe" required>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label for="flight-phone">WhatsApp Contact Number *</label>
                                            <input type="tel" class="form-control form-control-custom w-full" id="flight-phone" name="phone" placeholder="e.g. +88017..." required>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="form-group-custom mb-0">
                                            <label for="flight-email">Email Address *</label>
                                            <input type="email" class="form-control form-control-custom w-full" id="flight-email" name="email" placeholder="name@domain.com" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-primary-custom py-3 text-white">
                                        <i class="bi bi-airplane-engines-fill me-2"></i>Send Flight Booking Request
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

<!-- Flight Selection & Interactive Filtering Script -->
<script>
function selectFlight(fromAirport, toAirport, cabinClass, element) {
    // Fill the departure, arrival and class inputs
    const depInput = document.getElementById('flight-departure');
    const arrInput = document.getElementById('flight-arrival');
    const classSelect = document.getElementById('flight-class');

    if (depInput) {
        depInput.value = fromAirport;
        depInput.classList.add('is-valid');
        setTimeout(() => depInput.classList.remove('is-valid'), 1500);
    }
    if (arrInput) {
        arrInput.value = toAirport;
        arrInput.classList.add('is-valid');
        setTimeout(() => arrInput.classList.remove('is-valid'), 1500);
    }
    if (classSelect) {
        // Class mapping: 'Economy class' -> 'Economy', 'Business class' -> 'Business', 'First class' -> 'First'
        let mappedClass = 'Economy';
        if (cabinClass.toLowerCase().includes('premium')) {
            mappedClass = 'Premium Economy';
        } else if (cabinClass.toLowerCase().includes('business')) {
            mappedClass = 'Business';
        } else if (cabinClass.toLowerCase().includes('first')) {
            mappedClass = 'First';
        }
        classSelect.value = mappedClass;
        classSelect.classList.add('is-valid');
        setTimeout(() => classSelect.classList.remove('is-valid'), 1500);
    }

    // Highlight the selected card
    const cards = document.querySelectorAll('.flight-list-card');
    cards.forEach(card => card.classList.remove('selected-flight'));
    if (element) {
        element.classList.add('selected-flight');
    }

    // Scroll to the booking form on smaller viewports
    if (window.innerWidth < 992) {
        const formElement = document.getElementById('flight-booking-form');
        if (formElement) {
            formElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
}

// Client-side real-time dynamic filtering
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('flight-search');
    const priceFilter = document.getElementById('flight-price-filter');
    const flightCards = document.querySelectorAll('.flight-list-card');
    const noFlightsMessage = document.getElementById('no-flights-message');

    function filterFlights() {
        const query = searchInput.value.toLowerCase().trim();
        const priceRange = priceFilter.value;

        flightCards.forEach(card => {
            const airline = card.getAttribute('data-airline').toLowerCase();
            const cabin = card.getAttribute('data-cabin').toLowerCase();
            const depCode = card.getAttribute('data-dep-code').toLowerCase();
            const depCity = card.getAttribute('data-dep-city').toLowerCase();
            const destCode = card.getAttribute('data-dest-code').toLowerCase();
            const destCity = card.getAttribute('data-dest-city').toLowerCase();
            const price = parseFloat(card.getAttribute('data-price'));

            const matchesSearch = airline.includes(query) || 
                                  cabin.includes(query) || 
                                  depCode.includes(query) || 
                                  depCity.includes(query) || 
                                  destCode.includes(query) || 
                                  destCity.includes(query);
            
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

        const visibleCards = Array.from(flightCards).filter(c => !c.classList.contains('d-none'));
        if (visibleCards.length === 0) {
            noFlightsMessage.classList.remove('d-none');
        } else {
            noFlightsMessage.classList.add('d-none');
        }
    }

    if (searchInput) searchInput.addEventListener('input', filterFlights);
    if (priceFilter) priceFilter.addEventListener('change', filterFlights);
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
