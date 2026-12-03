<?php
/**
 * AJAX Submit Handler - Hotel Bookings
 */

header('Content-Type: application/json');

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$csrf_token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
if (!verify_csrf_token($csrf_token)) {
    echo json_encode(['status' => 'error', 'message' => 'Security token verification failed. Please refresh and try again.']);
    exit;
}

// Extract variables
$destination = isset($_POST['destination']) ? trim($_POST['destination']) : '';
$check_in = isset($_POST['check_in']) ? trim($_POST['check_in']) : '';
$check_out = isset($_POST['check_out']) ? trim($_POST['check_out']) : '';
$guests = isset($_POST['guests']) ? intval($_POST['guests']) : 1;
$rooms = isset($_POST['rooms']) ? intval($_POST['rooms']) : 1;
$full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';

// Validation
if (empty($destination) || empty($check_in) || empty($check_out) || empty($full_name) || empty($phone) || empty($email)) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill in all required booking fields.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO hotel_requests (destination, check_in, check_out, guests, rooms, full_name, phone, email, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->execute([
        $destination,
        $check_in,
        $check_out,
        $guests,
        $rooms,
        $full_name,
        $phone,
        $email
    ]);

    // Format WhatsApp message
    $whatsapp_num = get_setting('whatsapp_number', '8801712345678');
    $wa_msg = "Hello AeroVisa!\n\nI want to request a HOTEL booking quote:\n\n";
    $wa_msg .= "• *Name:* " . $full_name . "\n";
    $wa_msg .= "• *Phone:* " . $phone . "\n";
    $wa_msg .= "• *Destination:* " . $destination . "\n";
    $wa_msg .= "• *Stay Dates:* From " . $check_in . " to " . $check_out . "\n";
    $wa_msg .= "• *Rooms:* " . $rooms . " | *Guests:* " . $guests . "\n\n";
    $wa_msg .= "Please check room configurations and send quotes.";

    $whatsapp_url = build_whatsapp_url($whatsapp_num, $wa_msg);

    echo json_encode([
        'status' => 'success',
        'message' => 'Your hotel reservation request has been logged. We will contact you shortly with the best hotel quotes!',
        'whatsapp_url' => $whatsapp_url
    ]);
} catch (PDOException $e) {
    error_log("Database error in hotel submission: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Database error. Failed to save hotel booking.']);
}
?>
