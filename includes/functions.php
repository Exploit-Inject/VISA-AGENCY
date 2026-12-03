<?php
/**
 * Core Helper & Security Functions
 */

if (!defined('SECURE_ACCESS')) {
    die('Direct access not permitted');
}

/**
 * Sanitize user output to prevent XSS (Cross Site Scripting)
 * @param string|array $data
 * @return string|array
 */
function clean($data) {
    if (is_array($data)) {
        return array_map('clean', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate a CSRF token and store it in session
 * @return string
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify if the submitted CSRF token matches the session token
 * @param string $token
 * @return bool
 */
function verify_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Fetch all website settings from the settings table
 * Caches settings in a static variable for performance
 * @return array Key-value settings array
 */
function get_settings() {
    global $pdo;
    static $settings = null;
    
    if ($settings === null) {
        $settings = [];
        try {
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
            while ($row = $stmt->fetch()) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        } catch (PDOException $e) {
            error_log("Failed to fetch settings: " . $e->getMessage());
        }
    }
    return $settings;
}

/**
 * Fetch a single setting value
 * @param string $key Setting name
 * @param string $default Default value if setting not found
 * @return string
 */
function get_setting($key, $default = '') {
    $settings = get_settings();
    return isset($settings[$key]) ? $settings[$key] : $default;
}

/**
 * Build URL to redirect a user to WhatsApp with a pre-filled, formatted message
 * @param string $phone Client WhatsApp number (without '+' or leading zeros, e.g., 8801712345678)
 * @param string $message Formatted text message
 * @return string WhatsApp URL
 */
function build_whatsapp_url($phone, $message) {
    // Sanitize phone number (digits only)
    $clean_phone = preg_replace('/[^0-9]/', '', $phone);
    return "https://api.whatsapp.com/send?phone=" . urlencode($clean_phone) . "&text=" . urlencode($message);
}

/**
 * Verify admin session. Redirects to login if not authenticated.
 */
function require_admin_login() {
    if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: " . BASE_URL . "admin/login.php");
        exit;
    }
}

/**
 * Helper to upload files safely (specifically for passports or images)
 * @param array $file_post $_FILES array element
 * @param string $target_dir Target directory relative to project root
 * @param array $allowed_exts Allowed file extensions (e.g. ['jpg', 'jpeg', 'png', 'pdf'])
 * @param int $max_size Maximum file size in bytes (default 50MB)
 * @return array Array with status (bool), message (string), and filename (string)
 */
function upload_file($file_post, $target_dir, $allowed_exts = ['jpg', 'jpeg', 'png', 'pdf'], $max_size = 52428800) {
    if (!isset($file_post) || $file_post['error'] !== UPLOAD_ERR_OK) {
        return [
            'status' => false,
            'message' => 'No file uploaded or error during upload.',
            'filename' => ''
        ];
    }

    $file_size = $file_post['size'];
    if ($file_size > $max_size) {
        return [
            'status' => false,
            'message' => 'File exceeds maximum allowed size (' . ($max_size / 1024 / 1024) . 'MB).',
            'filename' => ''
        ];
    }

    $file_tmp = $file_post['tmp_name'];
    $original_name = basename($file_post['name']);
    $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_exts)) {
        return [
            'status' => false,
            'message' => 'Invalid file type. Allowed types: ' . implode(', ', $allowed_exts),
            'filename' => ''
        ];
    }

    // Verify actual file content mime type for extra security
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file_tmp);
    finfo_close($finfo);

    $allowed_mimes = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'pdf' => 'application/pdf',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        'mp4' => 'video/mp4',
        'webm' => 'video/webm'
    ];

    $valid_mime = false;
    foreach ($allowed_exts as $ext) {
        if (isset($allowed_mimes[$ext]) && $allowed_mimes[$ext] === $mime_type) {
            $valid_mime = true;
            break;
        }
    }

    if (!$valid_mime) {
        return [
            'status' => false,
            'message' => 'Security check failed. File content does not match its extension.',
            'filename' => ''
        ];
    }

    // Create target directory if it doesn't exist
    $full_target_dir = __DIR__ . '/../' . $target_dir;
    if (!is_dir($full_target_dir)) {
        mkdir($full_target_dir, 0755, true);
    }

    // Generate unique file name to avoid collision and sanitization issues
    $new_filename = bin2hex(random_bytes(16)) . '.' . $file_ext;
    $dest_path = $full_target_dir . '/' . $new_filename;

    if (move_uploaded_file($file_tmp, $dest_path)) {
        return [
            'status' => true,
            'message' => 'File uploaded successfully.',
            'filename' => $target_dir . '/' . $new_filename
        ];
    } else {
        return [
            'status' => false,
            'message' => 'Failed to move uploaded file.',
            'filename' => ''
        ];
    }
}

/**
 * Generate a URL-friendly slug from string
 * @param string $text
 * @return string
 */
function slugify($text) {
    // replace non letter or digits by -
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    // transliterate
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    // remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);
    // trim
    $text = trim($text, '-');
    // remove duplicate -
    $text = preg_replace('~-+~', '-', $text);
    // lowercase
    $text = strtolower($text);
    
    if (empty($text)) {
        return 'n-a';
    }
    return $text;
}

/**
 * Display status badge HTML for requests
 * @param string $status
 * @return string HTML Badge
 */
function get_status_badge($status) {
    $status = strtolower($status);
    switch ($status) {
        case 'pending':
        case 'new':
            return '<span class="badge bg-warning text-dark px-2 py-1 rounded-pill"><i class="bi bi-clock-history me-1"></i> Pending</span>';
        case 'processing':
        case 'contacted':
            return '<span class="badge bg-info text-white px-2 py-1 rounded-pill"><i class="bi bi-arrow-repeat me-1"></i> Contacted</span>';
        case 'approved':
        case 'confirmed':
        case 'read':
        case 'replied':
            return '<span class="badge bg-success text-white px-2 py-1 rounded-pill"><i class="bi bi-check-circle me-1"></i> Approved</span>';
        case 'rejected':
        case 'cancelled':
            return '<span class="badge bg-danger text-white px-2 py-1 rounded-pill"><i class="bi bi-x-circle me-1"></i> Cancelled</span>';
        default:
            return '<span class="badge bg-secondary text-white px-2 py-1 rounded-pill">' . ucfirst($status) . '</span>';
    }
}
?>
