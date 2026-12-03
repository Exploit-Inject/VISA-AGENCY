<?php
/**
 * AJAX Submit Handler - Contact Form Messages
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
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validation
if (empty($name) || empty($phone) || empty($email) || empty($subject) || empty($message)) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill in all required message fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Please supply a valid email address.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO contacts (name, phone, email, subject, message, status) VALUES (?, ?, ?, ?, ?, 'New')");
    $stmt->execute([
        $name,
        $phone,
        $email,
        $subject,
        $message
    ]);

    // Format WhatsApp message
    $whatsapp_num = get_setting('whatsapp_number', '8801712345678');
    $wa_msg = "Hello AeroVisa!\n\nI have sent a contact message via your website contact page:\n\n";
    $wa_msg .= "• *Name:* " . $name . "\n";
    $wa_msg .= "• *Phone:* " . $phone . "\n";
    $wa_msg .= "• *Email:* " . $email . "\n";
    $wa_msg .= "• *Subject:* " . $subject . "\n";
    $wa_msg .= "• *Message:* " . $message . "\n";

    $whatsapp_url = build_whatsapp_url($whatsapp_num, $wa_msg);

    echo json_encode([
        'status' => 'success',
        'message' => 'Your message was successfully logged to our dashboard. You will now be redirected to WhatsApp to speak with our support desk.',
        'whatsapp_url' => $whatsapp_url
    ]);
} catch (PDOException $e) {
    error_log("Database error in contact submission: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Database error. Failed to save contact message.']);
}
?>
