<?php
/**
 * Admin Panel Dashboard Index Page - AeroVisa & Travels
 */

define('SECURE_ACCESS', true);
$admin_page = 'dashboard';
$page_header = 'Dashboard Analytics';

require_once __DIR__ . '/includes/header.php';

// 1. Fetch Metric Totals
try {
    $total_visa = $pdo->query("SELECT COUNT(*) FROM visa_requests")->fetchColumn();
    $total_flight = $pdo->query("SELECT COUNT(*) FROM flight_requests")->fetchColumn();
    $total_hotel = $pdo->query("SELECT COUNT(*) FROM hotel_requests")->fetchColumn();
    $total_blogs = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
    
    // Count pending entries
    $pending_visa = $pdo->query("SELECT COUNT(*) FROM visa_requests WHERE status = 'Pending'")->fetchColumn();
    $pending_flight = $pdo->query("SELECT COUNT(*) FROM flight_requests WHERE status = 'Pending'")->fetchColumn();
    $pending_hotel = $pdo->query("SELECT COUNT(*) FROM hotel_requests WHERE status = 'Pending'")->fetchColumn();
    $total_pending = $pending_visa + $pending_flight + $pending_hotel;
} catch (PDOException $e) {
    error_log("Database metrics error: " . $e->getMessage());
    $total_visa = $total_flight = $total_hotel = $total_blogs = $total_pending = 0;
}

// 2. Fetch Recent Activities Logs (Last 5 VISA requests, Flights & Hotels)
try {
    $recent_visas = $pdo->query("SELECT vr.*, v.country_name, v.visa_type FROM visa_requests vr LEFT JOIN visas v ON vr.visa_id = v.id ORDER BY vr.created_at DESC LIMIT 5")->fetchAll();
    $recent_flights = $pdo->query("SELECT * FROM flight_requests ORDER BY created_at DESC LIMIT 5")->fetchAll();
    $recent_hotels = $pdo->query("SELECT * FROM hotel_requests ORDER BY created_at DESC LIMIT 5")->fetchAll();
} catch (PDOException $e) {
    error_log("Database activity logs error: " . $e->getMessage());
    $recent_visas = $recent_flights = $recent_hotels = [];
}

// 3. Compile Monthly Request Trends data for Chart.js
$chart_months = [];
$chart_counts = [];

try {
    $chart_stmt = $pdo->query("
        SELECT DATE_FORMAT(created_at, '%b %Y') as month_label, COUNT(id) as req_count 
        FROM (
            SELECT created_at, id FROM visa_requests 
            UNION ALL 
            SELECT created_at, id FROM flight_requests 
            UNION ALL 
            SELECT created_at, id FROM hotel_requests
        ) combined 
        GROUP BY month_label 
        ORDER BY MIN(created_at) ASC 
        LIMIT 6
    ");
    $chart_data = $chart_stmt->fetchAll();
    
    foreach ($chart_data as $row) {
        $chart_months[] = $row['month_label'];
        $chart_counts[] = $row['req_count'];
    }
} catch (PDOException $e) {
    error_log("Database chart rendering query error: " . $e->getMessage());
}

// Set up default chart data if database is empty
if (empty($chart_months)) {
    $chart_months = ['Jan 2026', 'Feb 2026', 'Mar 2026', 'Apr 2026', 'May 2026', 'Jun 2026'];
    $chart_counts = [5, 12, 8, 25, 18, $total_visa + $total_flight + $total_hotel];
}
?>

<!-- Metric Cards Row -->
<div class="row g-4 mb-4">
    <!-- VISA Applications -->
    <div class="col-md-3">
        <div class="metric-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small fw-semibold">VISA Applications</span>
                <div class="metric-val"><?php echo $total_visa; ?></div>
            </div>
            <div class="metric-icon-box bg-primary text-white">
                <i class="bi bi-passport"></i>
            </div>
        </div>
    </div>
    <!-- Flight Reservations -->
    <div class="col-md-3">
        <div class="metric-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small fw-semibold">Flight Requests</span>
                <div class="metric-val"><?php echo $total_flight; ?></div>
            </div>
            <div class="metric-icon-box bg-info text-white">
                <i class="bi bi-airplane"></i>
            </div>
        </div>
    </div>
    <!-- Hotel Requests -->
    <div class="col-md-3">
        <div class="metric-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small fw-semibold">Hotel Bookings</span>
                <div class="metric-val"><?php echo $total_hotel; ?></div>
            </div>
            <div class="metric-icon-box bg-success text-white">
                <i class="bi bi-building"></i>
            </div>
        </div>
    </div>
    <!-- Total Pending Queries -->
    <div class="col-md-3">
        <div class="metric-card d-flex align-items-center justify-content-between" style="border-color: #ffc107 !important;">
            <div>
                <span class="text-muted small fw-semibold text-warning">Pending Inquiries</span>
                <div class="metric-val text-warning"><?php echo $total_pending; ?></div>
            </div>
            <div class="metric-icon-box bg-warning text-dark">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>
</div>

<!-- Chart & Stats Summary -->
<div class="row g-4 mb-4">
    <!-- Chart Column -->
    <div class="col-lg-8">
        <div class="chart-container">
            <h5 class="fw-bold mb-4">Travel Requests Trend</h5>
            <div style="height: 300px; position: relative;">
                <canvas id="reqTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Quick Actions Card -->
    <div class="col-lg-4">
        <div class="card border-0 p-4 h-100 shadow-sm" style="border-radius: 12px; border: 1px solid var(--admin-card-border) !important;">
            <h5 class="fw-bold mb-3">Quick Navigation Shortcuts</h5>
            <div class="d-grid gap-2">
                <a href="<?php echo BASE_URL; ?>admin/visas.php" class="btn btn-outline-dark text-start py-3 px-3"><i class="bi bi-plus-circle me-2 text-primary-color"></i>Add VISA Package</a>
                <a href="<?php echo BASE_URL; ?>admin/blogs.php" class="btn btn-outline-dark text-start py-3 px-3"><i class="bi bi-plus-circle me-2 text-primary-color"></i>Write New Blog</a>
                <a href="<?php echo BASE_URL; ?>admin/banners.php" class="btn btn-outline-dark text-start py-3 px-3"><i class="bi bi-images me-2 text-primary-color"></i>Homepage Sliders</a>
                <a href="<?php echo BASE_URL; ?>admin/settings.php" class="btn btn-outline-dark text-start py-3 px-3"><i class="bi bi-gear me-2 text-primary-color"></i>General Settings</a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Inquiries Log Section -->
<div class="admin-table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="fw-bold m-0"><i class="bi bi-clock-history me-2 text-primary-color"></i>Recent Customer Submissions</h5>
        <div class="nav nav-pills" id="inquiryTabs" role="tablist">
            <button class="nav-link active py-1 px-3 me-2" id="visa-tab" data-bs-toggle="tab" data-bs-target="#visa-pane" type="button" role="tab" aria-controls="visa-pane" aria-selected="true">VISA</button>
            <button class="nav-link py-1 px-3 me-2" id="flight-tab" data-bs-toggle="tab" data-bs-target="#flight-pane" type="button" role="tab" aria-controls="flight-pane" aria-selected="false">Flights</button>
            <button class="nav-link py-1 px-3" id="hotel-tab" data-bs-toggle="tab" data-bs-target="#hotel-pane" type="button" role="tab" aria-controls="hotel-pane" aria-selected="false">Hotels</button>
        </div>
    </div>
    
    <div class="tab-content" id="inquiryTabsContent">
        <!-- VISA tab pane -->
        <div class="tab-pane fade show active" id="visa-pane" role="tabpanel" aria-labelledby="visa-tab">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Country</th>
                            <th>Passport</th>
                            <th>Travel Date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($recent_visas)): ?>
                            <?php foreach($recent_visas as $rv): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?php echo clean($rv['full_name']); ?></div>
                                        <small class="text-muted"><?php echo clean($rv['phone']); ?></small>
                                    </td>
                                    <td><?php echo !empty($rv['country_name']) ? clean($rv['country_name']) : 'Custom'; ?></td>
                                    <td><code><?php echo clean($rv['passport_number']); ?></code></td>
                                    <td><?php echo date('M d, Y', strtotime($rv['travel_date'])); ?></td>
                                    <td><?php echo get_status_badge($rv['status']); ?></td>
                                    <td class="text-end">
                                        <a href="visa-requests.php" class="btn btn-sm btn-light border"><i class="bi bi-eye"></i> Manage</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">No visa requests submitted yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Flights tab pane -->
        <div class="tab-pane fade" id="flight-pane" role="tabpanel" aria-labelledby="flight-tab">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Route</th>
                            <th>Date</th>
                            <th>Class & Guests</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($recent_flights)): ?>
                            <?php foreach($recent_flights as $rf): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?php echo clean($rf['full_name']); ?></div>
                                        <small class="text-muted"><?php echo clean($rf['phone']); ?></small>
                                    </td>
                                    <td><?php echo clean($rf['departure_from']); ?> <i class="bi bi-arrow-right"></i> <?php echo clean($rf['arrival_to']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($rf['departure_date'])); ?></td>
                                    <td><?php echo clean($rf['cabin_class']); ?> (x<?php echo $rf['passengers']; ?>)</td>
                                    <td><?php echo get_status_badge($rf['status']); ?></td>
                                    <td class="text-end">
                                        <a href="flight-bookings.php" class="btn btn-sm btn-light border"><i class="bi bi-eye"></i> Manage</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">No flight booking requests submitted yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Hotels tab pane -->
        <div class="tab-pane fade" id="hotel-pane" role="tabpanel" aria-labelledby="hotel-tab">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Destination</th>
                            <th>Duration</th>
                            <th>Rooms & Guests</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($recent_hotels)): ?>
                            <?php foreach($recent_hotels as $rh): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?php echo clean($rh['full_name']); ?></div>
                                        <small class="text-muted"><?php echo clean($rh['phone']); ?></small>
                                    </td>
                                    <td><?php echo clean($rh['destination']); ?></td>
                                    <td><?php echo date('M d', strtotime($rh['check_in'])); ?> to <?php echo date('M d, Y', strtotime($rh['check_out'])); ?></td>
                                    <td><?php echo $rh['rooms']; ?> Room(s) / <?php echo $rh['guests']; ?> Guest(s)</td>
                                    <td><?php echo get_status_badge($rh['status']); ?></td>
                                    <td class="text-end">
                                        <a href="hotel-bookings.php" class="btn btn-sm btn-light border"><i class="bi bi-eye"></i> Manage</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">No hotel bookings submitted yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js line plot initialization script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('reqTrendChart').getContext('2d');
    
    // Create gradient fill
    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(255, 107, 53, 0.3)');
    gradient.addColorStop(1, 'rgba(255, 107, 53, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_months); ?>,
            datasets: [{
                label: 'Combined Submissions',
                data: <?php echo json_encode($chart_counts); ?>,
                borderColor: '#ff6b35',
                borderWidth: 3,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#ff6b35',
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#eaeef2' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
