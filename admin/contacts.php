<?php
/**
 * Admin Panel - Contact Messages Manager
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

// 1. Update status POST request
$alert_msg = '';
$alert_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $msg_id = intval($_POST['message_id']);
    $new_status = clean($_POST['status']);
    
    $csrf = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verify_csrf_token($csrf)) {
        $alert_msg = 'Security token failed. Action blocked.';
        $alert_type = 'danger';
    } else {
        try {
            $update_stmt = $pdo->prepare("UPDATE contacts SET status = ? WHERE id = ?");
            $update_stmt->execute([$new_status, $msg_id]);
            $alert_msg = "Message status updated successfully to: <strong>" . ucfirst($new_status) . "</strong>";
        } catch (PDOException $e) {
            error_log("Failed to update message: " . $e->getMessage());
            $alert_msg = 'Database error updating contact message.';
            $alert_type = 'danger';
        }
    }
}

// 2. Fetch Contact Messages
try {
    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
    $messages = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to fetch contacts: " . $e->getMessage());
    $messages = [];
}

$admin_page = 'contacts';
$page_header = 'Contact Messages Logs';
require_once __DIR__ . '/includes/header.php';
$csrf_token = generate_csrf_token();
?>

<!-- Info -->
<div class="mb-4">
    <p class="text-muted small">Monitor incoming client support queries, issues, and inquiries submitted via the Contact page.</p>
</div>

<!-- Alerts -->
<?php if (!empty($alert_msg)): ?>
    <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert" style="border-radius: 8px;">
        <i class="bi <?php echo $alert_type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2"></i>
        <?php echo $alert_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Table Grid -->
<div class="admin-table-card">
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Subject</th>
                    <th>Message Details</th>
                    <th>Applied Date</th>
                    <th>Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg): ?>
                        <tr>
                            <!-- Sender -->
                            <td>
                                <div class="fw-bold"><?php echo clean($msg['name']); ?></div>
                                <div class="small text-muted mb-1"><i class="bi bi-telephone me-1"></i><?php echo clean($msg['phone']); ?></div>
                                <div class="small text-muted"><i class="bi bi-envelope me-1"></i><?php echo clean($msg['email']); ?></div>
                            </td>
                            
                            <!-- Subject -->
                            <td class="fw-semibold text-dark"><?php echo clean($msg['subject']); ?></td>
                            
                            <!-- Details -->
                            <td style="max-width: 300px;">
                                <p class="mb-0 text-muted small lh-base"><?php echo nl2br(clean($msg['message'])); ?></p>
                            </td>
                            
                            <!-- Date -->
                            <td><?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?></td>
                            
                            <!-- Status -->
                            <td><?php echo get_status_badge($msg['status']); ?></td>
                            
                            <!-- Actions Form -->
                            <td>
                                <form action="contacts.php" method="POST" class="d-flex align-items-center gap-1">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                    <input type="hidden" name="update_status" value="1">
                                    
                                    <select name="status" class="form-select form-select-sm border py-1" style="border-radius: 8px; width: 120px;">
                                        <option value="New" <?php echo $msg['status'] === 'New' ? 'selected' : ''; ?>>New</option>
                                        <option value="Read" <?php echo $msg['status'] === 'Read' ? 'selected' : ''; ?>>Read</option>
                                        <option value="Replied" <?php echo $msg['status'] === 'Replied' ? 'selected' : ''; ?>>Replied</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary py-1 px-2" style="border-radius: 8px;" title="Save Status"><i class="bi bi-check-lg"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No contact messages logged in database yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
