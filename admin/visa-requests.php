<?php
/**
 * Admin Panel - VISA Applications Manager & CSV Exporter
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Check Admin Authentication
require_admin_login();

// --------------------------------------------------
// 1. Export CSV Feature
// --------------------------------------------------
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    // Clear any previous output buffers to avoid corrupting CSV files
    if (ob_get_level()) ob_end_clean();

    // Set download headers
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=visa_applications_' . date('Ymd_His') . '.csv');

    // Create stream pointer
    $output = fopen('php://output', 'w');

    // Output columns header row
    fputcsv($output, ['Request ID', 'Full Name', 'Phone Number', 'Email', 'Passport Number', 'Expected Travel Date', 'Country Destination', 'VISA Type', 'Submission Status', 'Applied Date']);

    try {
        $export_stmt = $pdo->query("
            SELECT vr.id, vr.full_name, vr.phone, vr.email, vr.passport_number, vr.travel_date, v.country_name, v.visa_type, vr.status, vr.created_at 
            FROM visa_requests vr 
            LEFT JOIN visas v ON vr.visa_id = v.id 
            ORDER BY vr.created_at DESC
        ");
        
        while ($row = $export_stmt->fetch(PDO::FETCH_ASSOC)) {
            fputcsv($output, [
                $row['id'],
                $row['full_name'],
                $row['phone'],
                $row['email'],
                $row['passport_number'],
                $row['travel_date'],
                !empty($row['country_name']) ? $row['country_name'] : 'Custom Inquiry',
                !empty($row['visa_type']) ? $row['visa_type'] : 'Custom',
                $row['status'],
                $row['created_at']
            ]);
        }
    } catch (PDOException $e) {
        error_log("Failed to compile CSV data: " . $e->getMessage());
    }

    fclose($output);
    exit;
}

// --------------------------------------------------
// 2. Update Request Status (POST Action)
// --------------------------------------------------
$alert_msg = '';
$alert_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $req_id = intval($_POST['request_id']);
    $new_status = clean($_POST['status']);
    
    $csrf = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verify_csrf_token($csrf)) {
        $alert_msg = 'Security check failed. Failed to update status.';
        $alert_type = 'danger';
    } else {
        try {
            $update_stmt = $pdo->prepare("UPDATE visa_requests SET status = ? WHERE id = ?");
            $update_stmt->execute([$new_status, $req_id]);
            $alert_msg = "Application status successfully updated to: <strong>" . ucfirst($new_status) . "</strong>";
        } catch (PDOException $e) {
            error_log("Failed to update status: " . $e->getMessage());
            $alert_msg = 'Database error. Failed to update status.';
            $alert_type = 'danger';
        }
    }
}

// --------------------------------------------------
// 3. Fetch Data Logs & Filters
// --------------------------------------------------
$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    // Generate SQL query
    $sql = "SELECT vr.*, v.country_name, v.visa_type 
            FROM visa_requests vr 
            LEFT JOIN visas v ON vr.visa_id = v.id 
            WHERE 1=1";
    $params = [];

    if (!empty($filter_status)) {
        $sql .= " AND vr.status = ?";
        $params[] = $filter_status;
    }

    if (!empty($search_query)) {
        $sql .= " AND (vr.full_name LIKE ? OR vr.passport_number LIKE ? OR vr.phone LIKE ? OR v.country_name LIKE ?)";
        $term = "%$search_query%";
        $params[] = $term;
        $params[] = $term;
        $params[] = $term;
        $params[] = $term;
    }

    $sql .= " ORDER BY vr.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $applications = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to load applications: " . $e->getMessage());
    $applications = [];
}

$admin_page = 'visa-requests';
$page_header = 'VISA Applications Log';
require_once __DIR__ . '/includes/header.php';
$csrf_token = generate_csrf_token();
?>

<!-- Action strip -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <p class="text-muted small mb-0">Manage visitor passport files, update approvals, and download tabular backups.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="visa-requests.php?export=csv" class="btn btn-dark"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Export to CSV</a>
    </div>
</div>

<!-- Alert feedback notices -->
<?php if (!empty($alert_msg)): ?>
    <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert" style="border-radius: 8px;">
        <i class="bi <?php echo $alert_type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2"></i>
        <?php echo $alert_msg; ?>
        <button type="button" class="btn-close" data-bs-alert="alert" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Filters Form Card -->
<div class="card border-0 bg-white p-3 mb-4" style="border-radius: 12px; border: 1px solid var(--admin-card-border) !important;">
    <form action="visa-requests.php" method="GET">
        <div class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control form-control-custom py-2" placeholder="Search applicant, passport, phone or country..." value="<?php echo clean($search_query); ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-control-custom py-2">
                    <option value="">All Statuses</option>
                    <option value="Pending" <?php echo $filter_status === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Processing" <?php echo $filter_status === 'Processing' ? 'selected' : ''; ?>>Processing / Contacted</option>
                    <option value="Approved" <?php echo $filter_status === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="Rejected" <?php echo $filter_status === 'Rejected' ? 'selected' : ''; ?>>Rejected / Cancelled</option>
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-primary-custom py-2"><i class="bi bi-funnel-fill me-2"></i>Apply Filters</button>
            </div>
        </div>
    </form>
</div>

<!-- Data Table Card -->
<div class="admin-table-card">
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th>Applicant Details</th>
                    <th>Passport No</th>
                    <th>Destination & Date</th>
                    <th>Files</th>
                    <th>Status</th>
                    <th>Manage Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($applications)): ?>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <!-- Applicant Details -->
                            <td>
                                <div class="fw-bold"><?php echo clean($app['full_name']); ?></div>
                                <div class="small text-muted mb-1"><i class="bi bi-envelope me-1"></i><?php echo clean($app['email']); ?></div>
                                <div class="small text-muted"><i class="bi bi-telephone me-1"></i><?php echo clean($app['phone']); ?></div>
                            </td>
                            
                            <!-- Passport -->
                            <td><code><?php echo clean($app['passport_number']); ?></code></td>
                            
                            <!-- Destination -->
                            <td>
                                <div class="fw-semibold"><?php echo !empty($app['country_name']) ? clean($app['country_name']) : 'Custom'; ?> (<?php echo !empty($app['visa_type']) ? clean($app['visa_type']) : 'Manual'; ?>)</div>
                                <div class="small text-muted mt-1"><i class="bi bi-calendar-event me-1"></i>Travel: <?php echo date('M d, Y', strtotime($app['travel_date'])); ?></div>
                            </td>
                            
                            <!-- Passport Upload PDF/PNG -->
                            <td>
                                <?php if (!empty($app['passport_file'])): ?>
                                    <a href="<?php echo BASE_URL . clean($app['passport_file']); ?>" target="_blank" class="btn btn-sm btn-outline-dark" style="border-radius: 8px;">
                                        <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>Passport Scan
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">No file</span>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Status Badge -->
                            <td><?php echo get_status_badge($app['status']); ?></td>
                            
                            <!-- Manage Status Toggle Form -->
                            <td>
                                <form action="visa-requests.php" method="POST" class="d-flex align-items-center gap-1">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="request_id" value="<?php echo $app['id']; ?>">
                                    <input type="hidden" name="update_status" value="1">
                                    
                                    <select name="status" class="form-select form-select-sm border py-1" style="border-radius: 8px; width: 120px;">
                                        <option value="Pending" <?php echo $app['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Processing" <?php echo $app['status'] === 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="Approved" <?php echo $app['status'] === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                        <option value="Rejected" <?php echo $app['status'] === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary py-1 px-2" style="border-radius: 8px;" title="Save Status"><i class="bi bi-check-lg"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No visa requests matched your search criteria.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
