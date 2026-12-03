<?php
/**
 * Admin Panel - Flight Bookings Inquiries Manager
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

// 1. Update Status Post Request
$alert_msg = '';
$alert_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $req_id = intval($_POST['request_id']);
    $new_status = clean($_POST['status']);
    
    $csrf = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verify_csrf_token($csrf)) {
        $alert_msg = 'Security token failed. Action blocked.';
        $alert_type = 'danger';
    } else {
        try {
            $update_stmt = $pdo->prepare("UPDATE flight_requests SET status = ? WHERE id = ?");
            $update_stmt->execute([$new_status, $req_id]);
            $alert_msg = "Flight request status successfully updated to: <strong>" . ucfirst($new_status) . "</strong>";
        } catch (PDOException $e) {
            error_log("Failed to update flight request: " . $e->getMessage());
            $alert_msg = 'Database error updating flight booking.';
            $alert_type = 'danger';
        }
    }
}

// 2. Fetch Requests
$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    $sql = "SELECT * FROM flight_requests WHERE 1=1";
    $params = [];

    if (!empty($filter_status)) {
        $sql .= " AND status = ?";
        $params[] = $filter_status;
    }

    if (!empty($search_query)) {
        $sql .= " AND (full_name LIKE ? OR departure_from LIKE ? OR arrival_to LIKE ? OR phone LIKE ?)";
        $term = "%$search_query%";
        $params[] = $term;
        $params[] = $term;
        $params[] = $term;
        $params[] = $term;
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $bookings = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch flight bookings: " . $e->getMessage());
    $bookings = [];
}

$admin_page = 'flight-bookings';
$page_header = 'Flight Reservations';
require_once __DIR__ . '/includes/header.php';
$csrf_token = generate_csrf_token();
?>

<!-- Info Strip -->
<div class="mb-4">
    <p class="text-muted small">Manage flight routing queries, check route classes, passengers count, and contact numbers.</p>
</div>

<!-- Alerts -->
<?php if (!empty($alert_msg)): ?>
    <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert" style="border-radius: 8px;">
        <i class="bi <?php echo $alert_type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2"></i>
        <?php echo $alert_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Filters Form -->
<div class="card border-0 bg-white p-3 mb-4" style="border-radius: 12px; border: 1px solid var(--admin-card-border) !important;">
    <form action="flight-bookings.php" method="GET">
        <div class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control form-control-custom py-2" placeholder="Search applicant, route departure or arrival..." value="<?php echo clean($search_query); ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-control-custom py-2">
                    <option value="">All Statuses</option>
                    <option value="Pending" <?php echo $filter_status === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Contacted" <?php echo $filter_status === 'Contacted' ? 'selected' : ''; ?>>Contacted</option>
                    <option value="Confirmed" <?php echo $filter_status === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="Cancelled" <?php echo $filter_status === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-primary-custom py-2"><i class="bi bi-funnel-fill me-2"></i>Apply Filters</button>
            </div>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="admin-table-card">
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th>Applicant Details</th>
                    <th>Route Parameters</th>
                    <th>Dates</th>
                    <th>Class & Passengers</th>
                    <th>Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($bookings)): ?>
                    <?php foreach ($bookings as $bk): ?>
                        <tr>
                            <!-- Applicant -->
                            <td>
                                <div class="fw-bold"><?php echo clean($bk['full_name']); ?></div>
                                <div class="small text-muted mb-1"><i class="bi bi-telephone me-1"></i><?php echo clean($bk['phone']); ?></div>
                                <div class="small text-muted"><i class="bi bi-envelope me-1"></i><?php echo clean($bk['email']); ?></div>
                            </td>
                            
                            <!-- Route -->
                            <td>
                                <span class="badge bg-green text-dark rounded-sm px-2 py-1 mb-1"><?php echo clean($bk['departure_from']); ?></span>
                                <i class="bi bi-arrow-right mx-1"></i>
                                <span class="badge bg-green text-dark rounded-sm px-2 py-1 mb-1"><?php echo clean($bk['arrival_to']); ?></span>
                            </td>
                            
                            <!-- Dates -->
                            <td>
                                <div><span class="small text-muted">Out:</span> <?php echo date('M d, Y', strtotime($bk['departure_date'])); ?></div>
                                <?php if (!empty($bk['return_date'])): ?>
                                    <div class="mt-1"><span class="small text-muted">Ret:</span> <?php echo date('M d, Y', strtotime($bk['return_date'])); ?></div>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Class & Passengers -->
                            <td>
                                <div class="fw-semibold text-dark"><?php echo clean($bk['cabin_class']); ?></div>
                                <div class="small text-muted mt-1">Passengers: <strong>x<?php echo $bk['passengers']; ?></strong></div>
                            </td>
                            
                            <!-- Status -->
                            <td><?php echo get_status_badge($bk['status']); ?></td>
                            
                            <!-- Actions Form -->
                            <td>
                                <form action="flight-bookings.php" method="POST" class="d-flex align-items-center gap-1">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="request_id" value="<?php echo $bk['id']; ?>">
                                    <input type="hidden" name="update_status" value="1">
                                    
                                    <select name="status" class="form-select form-select-sm border py-1" style="border-radius: 8px; width: 120px;">
                                        <option value="Pending" <?php echo $bk['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Contacted" <?php echo $bk['status'] === 'Contacted' ? 'selected' : ''; ?>>Contacted</option>
                                        <option value="Confirmed" <?php echo $bk['status'] === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                        <option value="Cancelled" <?php echo $bk['status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary py-1 px-2" style="border-radius: 8px;" title="Save Status"><i class="bi bi-check-lg"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No flight reservations found in database.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
