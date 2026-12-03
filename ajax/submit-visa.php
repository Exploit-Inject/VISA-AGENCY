<?php
/**
 * AJAX Submit Handler - VISA Applications
 */

header('Content-Type: application/json');

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// Verify CSRF Token
$csrf_token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
if (!verify_csrf_token($csrf_token)) {
    echo json_encode(['status' => 'error', 'message' => 'Security token verification failed. Please refresh and try again.']);
    exit;
}

// Extract and sanitize inputs
$visa_id = isset($_POST['visa_id']) ? intval($_POST['visa_id']) : 0;
$country = isset($_POST['country']) ? trim($_POST['country']) : '';
$full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$passport_number = isset($_POST['passport_number']) ? trim($_POST['passport_number']) : '';
$travel_date = isset($_POST['travel_date']) ? trim($_POST['travel_date']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validation
if (empty($full_name) || empty($phone) || empty($email) || empty($passport_number) || empty($travel_date)) {
    echo json_encode(['status' => 'error', 'message' => 'Please complete all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Please supply a valid email address.']);
    exit;
}

// Handle Passport File Upload
if (!isset($_FILES['passport_file']) || $_FILES['passport_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => 'error', 'message' => 'Please upload a clear scan of your passport page.']);
    exit;
}

// Upload file to uploads/passports/
$upload_res = upload_file($_FILES['passport_file'], 'uploads/passports', ['jpg', 'jpeg', 'png', 'pdf'], 52428800);

if (!$upload_res['status']) {
    echo json_encode(['status' => 'error', 'message' => $upload_res['message']]);
    exit;
}

$passport_file_path = $upload_res['filename'];

// Insert into Database
try {
    $stmt = $pdo->prepare("INSERT INTO visa_requests (visa_id, full_name, phone, email, passport_number, travel_date, passport_file, message, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->execute([
        $visa_id > 0 ? $visa_id : null,
        $full_name,
        $phone,
        $email,
        $passport_number,
        $travel_date,
        $passport_file_path,
        $message
    ]);
    
    // Construct WhatsApp message
    $whatsapp_num = get_setting('whatsapp_number', '8801712345678');
    $wa_msg = "Hello AeroVisa!\n\nI have just submitted a VISA application file via your website.\n\n";
    $wa_msg .= "• *Name:* " . $full_name . "\n";
    $wa_msg .= "• *Phone:* " . $phone . "\n";
    $wa_msg .= "• *Destination:* " . $country . "\n";
    $wa_msg .= "• *Passport:* " . $passport_number . "\n";
    $wa_msg .= "• *Travel Date:* " . $travel_date . "\n";
    if (!empty($message)) {
        $wa_msg .= "• *Note:* " . $message . "\n";
    }
    $wa_msg .= "\nPlease review my document files and confirm pricing.";

    $whatsapp_url = build_whatsapp_url($whatsapp_num, $wa_msg);

    echo json_encode([
        'status' => 'success',
        'message' => 'Your application has been logged successfully! You will now be redirected to WhatsApp to submit your passport file.',
        'whatsapp_url' => $whatsapp_url
    ]);
} catch (PDOException $e) {
    error_log("Database error in visa submission: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Database error. Failed to save your application. Please contact support.']);
}
?>
