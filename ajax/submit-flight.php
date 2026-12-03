<?php
/**
 * AJAX Submit Handler - Flight Reservations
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
$departure_from = isset($_POST['departure_from']) ? trim($_POST['departure_from']) : '';
$arrival_to = isset($_POST['arrival_to']) ? trim($_POST['arrival_to']) : '';
$departure_date = isset($_POST['departure_date']) ? trim($_POST['departure_date']) : '';
$return_date = isset($_POST['return_date']) ? trim($_POST['return_date']) : '';
$passengers = isset($_POST['passengers']) ? intval($_POST['passengers']) : 1;
$cabin_class = isset($_POST['cabin_class']) ? trim($_POST['cabin_class']) : 'Economy';
$full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';

// Validation
if (empty($departure_from) || empty($arrival_to) || empty($departure_date) || empty($full_name) || empty($phone) || empty($email)) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill in all required booking fields.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO flight_requests (departure_from, arrival_to, departure_date, return_date, passengers, cabin_class, full_name, phone, email, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->execute([
        $departure_from,
        $arrival_to,
        $departure_date,
        !empty($return_date) ? $return_date : null,
        $passengers,
        $cabin_class,
        $full_name,
        $phone,
        $email
    ]);

    // Format WhatsApp message
    $whatsapp_num = get_setting('whatsapp_number', '8801712345678');
    $wa_msg = "Hello AeroVisa!\n\nI want to request a FLIGHT booking quote:\n\n";
    $wa_msg .= "• *Name:* " . $full_name . "\n";
    $wa_msg .= "• *Phone:* " . $phone . "\n";
    $wa_msg .= "• *Route:* From " . $departure_from . " to " . $arrival_to . "\n";
    $wa_msg .= "• *Date:* " . $departure_date . (!empty($return_date) ? " (Return: " . $return_date . ")" : "") . "\n";
    $wa_msg .= "• *Class:* " . $cabin_class . "\n";
    $wa_msg .= "• *Passengers:* " . $passengers . "\n\n";
    $wa_msg .= "Please check current ticket layouts and send me quotes.";

    $whatsapp_url = build_whatsapp_url($whatsapp_num, $wa_msg);

    echo json_encode([
        'status' => 'success',
        'message' => 'Your flight booking request has been logged. We will contact you shortly with the best airline quotes!',
        'whatsapp_url' => $whatsapp_url
    ]);
} catch (PDOException $e) {
    error_log("Database error in flight submission: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Database error. Failed to save flight request.']);
}
?>
