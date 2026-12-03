<?php
/**
 * Admin Panel - Flights CRUD Manager
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$alert_msg = '';
$alert_type = 'success';
$action = isset($_GET['action']) ? clean($_GET['action']) : '';
$flight_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$csrf_token = generate_csrf_token();

// --------------------------------------------------
// 1. DELETE ACTION
// --------------------------------------------------
if ($action === 'delete' && $flight_id > 0) {
    $submitted_csrf = isset($_GET['csrf']) ? clean($_GET['csrf']) : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security check failed. Delete action blocked.';
        $alert_type = 'danger';
    } else {
        try {
            $del_stmt = $pdo->prepare("DELETE FROM flights WHERE id = ?");
            $del_stmt->execute([$flight_id]);
            $alert_msg = 'Flight deal successfully deleted.';
            $action = ''; // Redirect to listing
        } catch (PDOException $e) {
            error_log("Failed to delete flight: " . $e->getMessage());
            $alert_msg = 'Failed to delete flight deal. It may be linked to active customer requests.';
            $alert_type = 'danger';
            $action = '';
        }
    }
}

// --------------------------------------------------
// 2. ADD & EDIT PROCESS (POST REQUEST)
// --------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'add' || $action === 'edit')) {
    $submitted_csrf = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security token validation failed. Action blocked.';
        $alert_type = 'danger';
    } else {
        $airline_name = trim($_POST['airline_name']);
        $cabin_class = trim($_POST['cabin_class']);
        $departure_code = strtoupper(trim($_POST['departure_code']));
        $departure_airport = trim($_POST['departure_airport']);
        $destination_code = strtoupper(trim($_POST['destination_code']));
        $destination_airport = trim($_POST['destination_airport']);
        $stops = trim($_POST['stops']);
        $price = floatval($_POST['price']);
        $baggage_info = trim($_POST['baggage_info']);
        $status = trim($_POST['status']);

        // Check required fields
        if (empty($airline_name) || empty($cabin_class) || empty($departure_code) || empty($departure_airport) || empty($destination_code) || empty($destination_airport) || $price <= 0) {
            $alert_msg = 'Please complete all required fields correctly.';
            $alert_type = 'danger';
        } else {
            try {
                if ($action === 'add') {
                    $ins_sql = "INSERT INTO flights (airline_name, cabin_class, departure_code, departure_airport, destination_code, destination_airport, stops, price, baggage_info, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $pdo->prepare($ins_sql);
                    $stmt->execute([$airline_name, $cabin_class, $departure_code, $departure_airport, $destination_code, $destination_airport, $stops, $price, $baggage_info, $status]);
                    $alert_msg = 'Flight deal created successfully!';
                } else { // EDIT
                    $upd_sql = "UPDATE flights SET airline_name = ?, cabin_class = ?, departure_code = ?, departure_airport = ?, destination_code = ?, destination_airport = ?, stops = ?, price = ?, baggage_info = ?, status = ? WHERE id = ?";
                    $stmt = $pdo->prepare($upd_sql);
                    $stmt->execute([$airline_name, $cabin_class, $departure_code, $departure_airport, $destination_code, $destination_airport, $stops, $price, $baggage_info, $status, $flight_id]);
                    $alert_msg = 'Flight deal updated successfully!';
                }

                $action = ''; // return to list
            } catch (PDOException $e) {
                error_log("Failed to save flight deal: " . $e->getMessage());
                $alert_msg = 'Database error occurred. Failed to save flight deal.';
                $alert_type = 'danger';
            }
        }
    }
}

// --------------------------------------------------
// 4. FETCH INDIVIDUAL RECORD (FOR EDIT FORM)
// --------------------------------------------------
$flight_record = [];
if ($action === 'edit' && $flight_id > 0) {
    try {
        $f_stmt = $pdo->prepare("SELECT * FROM flights WHERE id = ?");
        $f_stmt->execute([$flight_id]);
        $flight_record = $f_stmt->fetch();
        if (!$flight_record) {
            $alert_msg = 'Requested flight record not found.';
            $alert_type = 'danger';
            $action = '';
        }
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
    }
}

// --------------------------------------------------
// 5. FETCH LISTING DATA
// --------------------------------------------------
$flights_list = [];
if (empty($action)) {
    try {
        $stmt = $pdo->query("SELECT * FROM flights ORDER BY id DESC");
        $flights_list = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed to list flights: " . $e->getMessage());
    }
}

$admin_page = 'flights';
$page_header = $action === 'add' ? 'Add Flight Deal' : ($action === 'edit' ? 'Edit Flight Deal' : 'Flight Deals Manager');
require_once __DIR__ . '/includes/header.php';
?>

<!-- Alerts -->
<?php if (!empty($alert_msg)): ?>
    <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert" style="border-radius: 8px;">
        <i class="bi <?php echo $alert_type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2"></i>
        <?php echo $alert_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- ==================================================
     ADD OR EDIT FORM LAYOUT
     ================================================== -->
<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0"><?php echo $action === 'add' ? 'Create New Flight Deal' : 'Modify Flight Details'; ?></h5>
            <a href="flights.php" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to List</a>
        </div>
        
        <form action="flights.php?action=<?php echo $action; ?><?php echo $action === 'edit' ? '&id=' . $flight_id : ''; ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="row">
                <!-- Airline Name -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="airline_name">Airline Name *</label>
                        <input type="text" class="form-control form-control-custom" id="airline_name" name="airline_name" placeholder="e.g. Qatar Airways" value="<?php echo $action === 'edit' ? clean($flight_record['airline_name']) : ''; ?>" required>
                    </div>
                </div>
                <!-- Cabin Class -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="cabin_class">Cabin Class *</label>
                        <select name="cabin_class" id="cabin_class" class="form-select form-control-custom" required>
                            <option value="Economy class" <?php echo ($action === 'edit' && $flight_record['cabin_class'] === 'Economy class') ? 'selected' : ''; ?>>Economy Class</option>
                            <option value="Premium Economy" <?php echo ($action === 'edit' && $flight_record['cabin_class'] === 'Premium Economy') ? 'selected' : ''; ?>>Premium Economy</option>
                            <option value="Business class" <?php echo ($action === 'edit' && $flight_record['cabin_class'] === 'Business class') ? 'selected' : ''; ?>>Business Class</option>
                            <option value="First class" <?php echo ($action === 'edit' && $flight_record['cabin_class'] === 'First class') ? 'selected' : ''; ?>>First Class</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Departure Airport Code -->
                <div class="col-md-3 mb-3">
                    <div class="form-group-custom">
                        <label for="departure_code">Departure Code (e.g. DAC) *</label>
                        <input type="text" class="form-control form-control-custom" id="departure_code" name="departure_code" placeholder="DAC" maxlength="10" value="<?php echo $action === 'edit' ? clean($flight_record['departure_code']) : 'DAC'; ?>" required style="text-transform: uppercase;">
                    </div>
                </div>
                <!-- Departure Airport Name -->
                <div class="col-md-3 mb-3">
                    <div class="form-group-custom">
                        <label for="departure_airport">Departure City/Country *</label>
                        <input type="text" class="form-control form-control-custom" id="departure_airport" name="departure_airport" placeholder="e.g. Dhaka, BD" value="<?php echo $action === 'edit' ? clean($flight_record['departure_airport']) : 'Dhaka, BD'; ?>" required>
                    </div>
                </div>
                <!-- Destination Airport Code -->
                <div class="col-md-3 mb-3">
                    <div class="form-group-custom">
                        <label for="destination_code">Destination Code (e.g. DXB) *</label>
                        <input type="text" class="form-control form-control-custom" id="destination_code" name="destination_code" placeholder="DXB" maxlength="10" value="<?php echo $action === 'edit' ? clean($flight_record['destination_code']) : ''; ?>" required style="text-transform: uppercase;">
                    </div>
                </div>
                <!-- Destination Airport Name -->
                <div class="col-md-3 mb-3">
                    <div class="form-group-custom">
                        <label for="destination_airport">Destination City/Country *</label>
                        <input type="text" class="form-control form-control-custom" id="destination_airport" name="destination_airport" placeholder="e.g. Dubai, UAE" value="<?php echo $action === 'edit' ? clean($flight_record['destination_airport']) : ''; ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Stops -->
                <div class="col-md-4 mb-3">
                    <div class="form-group-custom">
                        <label for="stops">Stops *</label>
                        <select name="stops" id="stops" class="form-select form-control-custom" required>
                            <option value="Non-stop" <?php echo ($action === 'edit' && $flight_record['stops'] === 'Non-stop') ? 'selected' : ''; ?>>Non-stop</option>
                            <option value="1 Stop" <?php echo ($action === 'edit' && $flight_record['stops'] === '1 Stop') ? 'selected' : ''; ?>>1 Stop</option>
                            <option value="2 Stops" <?php echo ($action === 'edit' && $flight_record['stops'] === '2 Stops') ? 'selected' : ''; ?>>2 Stops</option>
                        </select>
                    </div>
                </div>
                <!-- Price -->
                <div class="col-md-4 mb-3">
                    <div class="form-group-custom">
                        <label for="price">Starting Price ($) *</label>
                        <input type="number" step="0.01" class="form-control form-control-custom" id="price" name="price" placeholder="e.g. 499.00" value="<?php echo $action === 'edit' ? $flight_record['price'] : ''; ?>" required>
                    </div>
                </div>
                <!-- Status -->
                <div class="col-md-4 mb-3">
                    <div class="form-group-custom">
                        <label for="status">Status *</label>
                        <select name="status" id="status" class="form-select form-control-custom" required>
                            <option value="Active" <?php echo ($action === 'edit' && $flight_record['status'] === 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo ($action === 'edit' && $flight_record['status'] === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Baggage / Notes Info -->
            <div class="mb-4">
                <div class="form-group-custom">
                    <label for="baggage_info">Baggage / Notes Info (e.g. 1 Baggage Allowed) *</label>
                    <input type="text" class="form-control form-control-custom" id="baggage_info" name="baggage_info" placeholder="e.g. 1 Baggage Allowed, 30kg Checked Luggage" value="<?php echo $action === 'edit' ? clean($flight_record['baggage_info']) : '1 Baggage Allowed'; ?>" required>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary-custom py-3 text-white"><i class="bi bi-save-fill me-2"></i>Save Flight Deal</button>
            </div>
        </form>
    </div>

<!-- ==================================================
     LISTING LAYOUT
     ================================================== -->
<?php else: ?>
    <!-- Top toolbar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted small m-0">Setup dynamic flight routes, airline partners, pricing tier deals, cabin class structures, stops count, and travel details.</p>
        <a href="flights.php?action=add" class="btn btn-primary-custom py-2 text-white"><i class="bi bi-plus-circle me-2"></i>Create Flight Deal</a>
    </div>

    <!-- Listing Table -->
    <div class="admin-table-card">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Airline Details</th>
                        <th>Route</th>
                        <th>Stops</th>
                        <th>Price Start</th>
                        <th>Baggage / Info</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($flights_list)): ?>
                        <?php foreach ($flights_list as $f): ?>
                            <tr>
                                <!-- Airline -->
                                <td>
                                    <span class="fw-bold text-dark"><i class="bi bi-airplane me-2 text-primary-color"></i><?php echo clean($f['airline_name']); ?></span>
                                    <span class="d-block small text-muted"><?php echo clean($f['cabin_class']); ?></span>
                                </td>
                                
                                <!-- Route -->
                                <td>
                                    <span class="fw-semibold text-dark"><?php echo clean($f['departure_code']); ?> → <?php echo clean($f['destination_code']); ?></span>
                                    <span class="d-block small text-muted"><?php echo clean($f['departure_airport']); ?> to <?php echo clean($f['destination_airport']); ?></span>
                                </td>
                                
                                <!-- Stops -->
                                <td><span class="badge bg-light text-dark border"><?php echo clean($f['stops']); ?></span></td>
                                
                                <!-- Price -->
                                <td class="fw-bold text-primary-color">$<?php echo number_format($f['price'], 2); ?></td>
                                
                                <!-- Baggage -->
                                <td><span class="small text-muted"><?php echo clean($f['baggage_info']); ?></span></td>

                                <!-- Status -->
                                <td>
                                    <?php if ($f['status'] === 'Active'): ?>
                                        <span class="badge bg-success text-white px-2 py-1 rounded-pill">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary text-white px-2 py-1 rounded-pill">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Actions -->
                                <td class="text-end">
                                    <a href="flights.php?action=edit&id=<?php echo $f['id']; ?>" class="btn btn-sm btn-light border me-1"><i class="bi bi-pencil"></i> Edit</a>
                                    <a href="flights.php?action=delete&id=<?php echo $f['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this flight deal?');"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No flight deals configured. Click 'Create Flight Deal' to add one.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
