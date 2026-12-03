<?php
/**
 * Central Licensing System Helper
 * Manages client-side activation and real-time/cached license verification.
 */
class LicenseVerifier {
    // private static $api_url = 'http://127.0.0.1/official/license_manager_portal/api/verify.php';
    // private static $api_url = 'https://license.exploitinject.dev/api/verify.php';
    private static $api_url = 'https://exploitinjectlicense.infinityfree.me/api/verify.php';

    /**
     * RSA 2048-bit Public Key used for verifying digital signatures from the license portal.
     */
    private static $public_key = "-----BEGIN PUBLIC KEY-----\n"
        . "MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAtFQySUD6XK4RcrDVRN5N\n"
        . "Iqnq9OGM6DGULA4EennLv4wmEnGdJwsgouY7f6Qu3G6+mwzdYMlcpxNgBpWfAQWe\n"
        . "XaZ59U+tzkGACTiUx9/fcsbUrzZ69hJp22lEeQKJf1W6Go9ckwq0r7YRSTNN3i3D\n"
        . "eCVAQxCIGB3zE5kBsGB7+2kxAGoW3yUqds7X45p0N0z+xAOofpgthYlhSz/9mptW\n"
        . "pDglWV/3ZfB3EgYwL9meHAeKdRYR/GLgwWxAIJp0fKOQBqKVKRpfpzEcbXn/Uhj9\n"
        . "afh7i9zS1RXvACgFK62GgVttT+wGqMA08unOYYmeqzcMuwEHPlgsf+ichTTTVKgq\n"
        . "VwIDAQAB\n"
        . "-----END PUBLIC KEY-----";

    /**
     * Main check function to run on boot.
     * Blocks execution and shows activation/error screen if key is missing or invalid.
     */
    public static function check($product_slug, $config_file) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 1. Read defined key if available
        $license_key = '';
        if (defined('LICENSE_KEY')) {
            $license_key = LICENSE_KEY;
        } elseif (file_exists($config_file)) {
            $content = file_get_contents($config_file);
            if (preg_match("/define\\(\\s*['\"]LICENSE_KEY['\"]\\s*,\\s*['\"](.*?)['\"]\\s*\\);/", $content, $matches)) {
                $license_key = $matches[1];
                if (!defined('LICENSE_KEY')) {
                    define('LICENSE_KEY', $license_key);
                }
            }
        }

        // 2. Handle Activation Form submission (from activation page)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['activate_license'])) {
            $license_key = trim($_POST['license_key'] ?? '');
            if (empty($license_key)) {
                $error = 'License key cannot be empty.';
                self::render_activation_ui($product_slug, $error);
            }

            // Verify with licensing server
            $res = self::call_api($product_slug, $license_key);
            if ($res && isset($res['status']) && $res['status'] === 'valid') {
                // Save to config file
                if (self::save_key_to_config($config_file, $license_key)) {
                    $_SESSION['license_verified_' . $product_slug] = $license_key;
                    // Redirect to reload page
                    header("Location: " . $_SERVER['REQUEST_URI']);
                    exit;
                } else {
                    $error = 'Failed to write license key to config file. Check file permissions.';
                    self::render_activation_ui($product_slug, $error);
                }
            } else {
                $error = $res['message'] ?? 'Activation failed. Please check your key.';
                self::render_activation_ui($product_slug, $error);
            }
        }

        // 3. If key is missing, show activation UI
        if (empty($license_key)) {
            self::render_activation_ui($product_slug);
        }

        // 4. Check cached session verification
        if (isset($_SESSION['license_verified_' . $product_slug]) && $_SESSION['license_verified_' . $product_slug] === $license_key) {
            return true;
        }

        // 5. Verify against licensing server
        $res = self::call_api($product_slug, $license_key);
        if ($res && isset($res['status']) && $res['status'] === 'valid') {
            $_SESSION['license_verified_' . $product_slug] = $license_key;
            return true;
        } else {
            // Suspended, Expired, Mismatch, or Invalid
            $error_msg = $res['message'] ?? 'License key is suspended or invalid.';
            unset($_SESSION['license_verified_' . $product_slug]);
            self::render_activation_ui($product_slug, $error_msg, true);
        }
    }

    /**
     * Verify license key during setup/installation without rendering UI.
     * Returns array with success status and message.
     */
    public static function verify_only($product_slug, $license_key) {
        $res = self::call_api($product_slug, $license_key);
        if ($res && isset($res['status']) && $res['status'] === 'valid') {
            return ['success' => true, 'message' => $res['message']];
        }
        return ['success' => false, 'message' => $res['message'] ?? 'Invalid license key.'];
    }

    /**
     * Cryptographically verifies the RSA digital signature from the central licensing portal
     */
    private static function verify_signature($data, $product_slug, $license_key, $domain) {
        if (!isset($data['signature']) || !isset($data['timestamp']) || empty($data['signature'])) {
            return false;
        }

        $status = $data['status'] ?? 'invalid';
        $timestamp = $data['timestamp'];

        // Replay prevention: reject signatures older than 24 hours
        if (abs(time() - intval($timestamp)) > 86400) {
            return false;
        }

        $payload_str = "{$status}|{$product_slug}|{$license_key}|{$domain}|{$timestamp}";
        $raw_signature = base64_decode($data['signature']);

        $pubkey_id = openssl_pkey_get_public(self::$public_key);
        if (!$pubkey_id) {
            return false;
        }

        $verify_result = openssl_verify($payload_str, $raw_signature, $pubkey_id, OPENSSL_ALGO_SHA256);
        if (function_exists('openssl_free_key')) {
            @openssl_free_key($pubkey_id);
        }

        return ($verify_result === 1);
    }

    /**
     * Solves InfinityFree / ByetHost aes.js JavaScript challenge
     */
    private static function solve_infinityfree_challenge($html) {
        if (!preg_match('/toNumbers\("([0-9a-fA-F]+)"\),\s*b\s*=\s*toNumbers\("([0-9a-fA-F]+)"\),\s*c\s*=\s*toNumbers\("([0-9a-fA-F]+)"\)/', $html, $m)) {
            return false;
        }
        $a_key = hex2bin($m[1]);
        $b_iv  = hex2bin($m[2]);
        $c_enc = hex2bin($m[3]);

        $decrypted = openssl_decrypt($c_enc, 'aes-128-cbc', $a_key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $b_iv);
        if ($decrypted === false) {
            return false;
        }
        return bin2hex($decrypted);
    }

    /**
     * Makes cURL request to central licensing server
     */
    private static function call_api($product_slug, $license_key) {
        $domain = $_SERVER['HTTP_HOST'] ?? 'localhost';
        
        $post_fields = [
            'product_slug' => $product_slug,
            'license_key'  => $license_key,
            'domain'       => $domain
        ];

        $test_cookie = isset($_SESSION['__if_test_cookie']) ? $_SESSION['__if_test_cookie'] : '';

        $execute_curl = function($cookie = '') use ($post_fields) {
            $ch = curl_init(self::$api_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
            if (!empty($cookie)) {
                curl_setopt($ch, CURLOPT_COOKIE, "__test={$cookie}");
            }
            $resp = curl_exec($ch);
            $err = curl_error($ch);
            if (PHP_VERSION_ID < 80000) {
                curl_close($ch);
            }
            return [$resp, $err];
        };

        list($response, $curl_error) = $execute_curl($test_cookie);

        // If InfinityFree anti-bot challenge is encountered, solve it and retry once
        if ($response && (strpos($response, '/aes.js') !== false || strpos($response, 'toNumbers(') !== false)) {
            $solved_cookie = self::solve_infinityfree_challenge($response);
            if ($solved_cookie) {
                $_SESSION['__if_test_cookie'] = $solved_cookie;
                list($response, $curl_error) = $execute_curl($solved_cookie);
            }
        }

        // Debug logging (only for healthcare since it's the main test bed)
        if ($product_slug === 'healthcare') {
            $log_data = "Date: " . date('Y-m-d H:i:s') . "\n";
            $log_data .= "URL: " . self::$api_url . "\n";
            $log_data .= "Slug: " . $product_slug . "\n";
            $log_data .= "Key: " . $license_key . "\n";
            $log_data .= "Domain: " . $domain . "\n";
            $log_data .= "Curl Error: " . $curl_error . "\n";
            $log_data .= "Raw Response: " . $response . "\n\n";
            @file_put_contents(__DIR__ . '/curl_debug.log', $log_data, FILE_APPEND);
        }

        if (!$response) {
            return ['status' => 'error', 'message' => 'Cannot contact licensing server. Check your network connection.'];
        }

        $data = json_decode($response, true);
        if (!$data || !is_array($data)) {
            return ['status' => 'error', 'message' => 'Invalid response payload from licensing server.'];
        }

        // Validate Cryptographic RSA Digital Signature
        if (!self::verify_signature($data, $product_slug, $license_key, $domain)) {
            return ['status' => 'invalid', 'message' => 'Security Warning: Signature verification failed. Server response may be forged or tampered with.'];
        }

        return $data;
    }

    /**
     * Dynamically writes/modifies LICENSE_KEY in config or .env file
     */
    public static function save_key_to_config($config_file, $license_key) {
        if (!file_exists($config_file)) {
            if (substr($config_file, -4) === '.env') {
                return file_put_contents($config_file, "LICENSE_KEY=" . $license_key . "\n") !== false;
            }
            $initial = "<?php\ndefine('LICENSE_KEY', '" . addslashes($license_key) . "');\n";
            return file_put_contents($config_file, $initial) !== false;
        }

        $content = file_get_contents($config_file);

        // Handle .env files
        if (substr($config_file, -4) === '.env') {
            if (preg_match('/LICENSE_KEY=/', $content)) {
                $content = preg_replace('/LICENSE_KEY=.*$/m', 'LICENSE_KEY=' . $license_key, $content);
            } else {
                $content .= "\nLICENSE_KEY=" . $license_key . "\n";
            }
            return file_put_contents($config_file, $content) !== false;
        }

        // Handle PHP config files
        if (strpos($content, 'LICENSE_KEY') !== false) {
            $content = preg_replace(
                "/define\(\s*['\"]LICENSE_KEY['\"]\s*,\s*['\"].*?['\"]\s*\);/",
                "define('LICENSE_KEY', '" . addslashes($license_key) . "');",
                $content
            );
        } else {
            if (strpos($content, '?>') !== false) {
                $content = str_replace('?>', "define('LICENSE_KEY', '" . addslashes($license_key) . "');\n?>", $content);
            } else {
                $content .= "\ndefine('LICENSE_KEY', '" . addslashes($license_key) . "');\n";
            }
        }
        return file_put_contents($config_file, $content) !== false;
    }

    /**
     * Renders a premium, aesthetic Activation UI
     */
    private static function render_activation_ui($product_slug, $error = '', $is_blocked = false) {
        // Clean output buffers to prevent partial loading of application layout
        while (ob_get_level()) {
            ob_end_clean();
        }
        
        $product_name = ucwords(str_replace(['-', '_'], ' ', $product_slug));
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>License Required - <?php echo htmlspecialchars($product_name); ?></title>
            <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
            <style>
                :root {
                    --bg: #0b0f19;
                    --panel-bg: rgba(17, 24, 39, 0.7);
                    --border: rgba(255, 255, 255, 0.08);
                    --text: #f3f4f6;
                    --text-muted: #9ca3af;
                    --primary: #3b82f6;
                    --primary-hover: #2563eb;
                    --success: #10b981;
                    --error: #ef4444;
                }
                * {
                    box-sizing: border-box;
                    margin: 0;
                    padding: 0;
                }
                body {
                    font-family: 'Plus Jakarta Sans', sans-serif;
                    background: radial-gradient(circle at top right, #1e1b4b, var(--bg));
                    color: var(--text);
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 20px;
                }
                .container {
                    background: var(--panel-bg);
                    border: 1px solid var(--border);
                    border-radius: 24px;
                    width: 100%;
                    max-width: 520px;
                    padding: 40px;
                    backdrop-filter: blur(16px);
                    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
                    text-align: center;
                    animation: fadeIn 0.6s ease;
                }
                @keyframes fadeIn {
                    from { opacity: 0; transform: translateY(20px); }
                    to { opacity: 1; transform: translateY(0); }
                }
                .logo-wrapper {
                    width: 70px;
                    height: 70px;
                    border-radius: 20px;
                    background: linear-gradient(135deg, var(--primary), #4f46e5);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 24px;
                    box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
                }
                .logo-wrapper svg {
                    width: 35px;
                    height: 35px;
                    fill: white;
                }
                h2 {
                    font-size: 1.8rem;
                    font-weight: 800;
                    margin-bottom: 8px;
                    letter-spacing: -0.5px;
                }
                p {
                    color: var(--text-muted);
                    font-size: 0.95rem;
                    line-height: 1.6;
                    margin-bottom: 30px;
                }
                .alert {
                    padding: 14px 18px;
                    border-radius: 12px;
                    margin-bottom: 24px;
                    font-size: 0.9rem;
                    font-weight: 500;
                    text-align: left;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                }
                .alert-danger {
                    background: rgba(239, 68, 68, 0.15);
                    border: 1px solid rgba(239, 68, 68, 0.25);
                    color: #fca5a5;
                }
                .form-group {
                    text-align: left;
                    margin-bottom: 24px;
                }
                label {
                    display: block;
                    font-size: 0.85rem;
                    font-weight: 600;
                    margin-bottom: 8px;
                    color: var(--text);
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                }
                input[type="text"] {
                    width: 100%;
                    background: rgba(255, 255, 255, 0.04);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                    padding: 14px 18px;
                    color: white;
                    font-size: 1rem;
                    font-family: inherit;
                    transition: all 0.3s ease;
                }
                input[type="text"]:focus {
                    outline: none;
                    border-color: var(--primary);
                    background: rgba(255, 255, 255, 0.08);
                    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
                }
                .btn {
                    width: 100%;
                    background: linear-gradient(135deg, var(--primary), #4f46e5);
                    border: none;
                    border-radius: 12px;
                    padding: 16px;
                    color: white;
                    font-size: 1rem;
                    font-weight: 700;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
                }
                .btn:hover {
                    background: linear-gradient(135deg, var(--primary-hover), #4338ca);
                    transform: translateY(-1px);
                    box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
                }
                .btn:active {
                    transform: translateY(0);
                }
                .footer-info {
                    font-size: 0.8rem;
                    color: var(--text-muted);
                    margin-top: 24px;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="logo-wrapper">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 6c1.4 0 2.5 1.1 2.5 2.5S13.4 12 12 12s-2.5-1.1-2.5-2.5S10.6 7 12 7zm0 12c-2.7 0-5.8-1.37-5.8-4v-1c0-.55.45-1 1-1h9.6c.55 0 1 .45 1 1v1c0 2.63-3.1 4-5.8 4z"/>
                    </svg>
                </div>
                <h2><?php echo $is_blocked ? 'License Blocked' : 'Activation Required'; ?></h2>
                <p><?php echo $is_blocked ? 'Your license has been suspended or expired. Please contact support.' : 'Please enter your license key to activate ' . htmlspecialchars($product_name) . '.'; ?></p>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-triangle"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!$is_blocked): ?>
                    <form method="POST" action="">
                        <input type="hidden" name="activate_license" value="1">
                        <div class="form-group">
                            <label for="license_key">License Key</label>
                            <input type="text" id="license_key" name="license_key" placeholder="XXXX-XXXX-XXXX-XXXX" required autocomplete="off">
                        </div>
                        <button type="submit" class="btn">Activate Script</button>
                    </form>
                <?php endif; ?>

                <div class="footer-info">
                    IP: <?php echo htmlspecialchars($_SERVER['SERVER_ADDR'] ?? '127.0.0.1'); ?> &bull; Domain: <?php echo htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'localhost'); ?>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}
