<?php 
/**
 * LEAVE APPROVAL CENTER - FINAL STABLE VERSION
 * File: manage.php
 * Project: Executive Pro 
 */

// 1. Initialize Buffering and Timezone at the absolute top
ob_start(); 
date_default_timezone_set('Asia/Dhaka');

// 2. Load Configuration and Security Functions
require_once '../../config.php'; 
require_once '../../includes/functions.php'; // Required for has_permission() and write_log()

if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 3. Permission Guard [cite: 18, 93]
if (!has_permission('manage_leave_management')) {
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'><h2>Access Denied</h2><p>You need 'manage_leave_management' permission.</p></div>");
}

/**
 * 4. LOGIC PROCESSING SECTION [cite: 12]
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $leave_id = (int)$_POST['leave_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']); 
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $admin_id = $_SESSION['user_id'];

    // DEDUCTION LOGIC: Only if Approved [cite: 12]
    if ($status == 'approved') {
        $info_query = mysqli_query($conn, "SELECT user_id, start_date, end_date FROM leave_requests WHERE id = $leave_id");
        $info = mysqli_fetch_assoc($info_query);
        
        if ($info) {
            $emp_id = $info['user_id'];
            $start = new DateTime($info['start_date']);
            $end = new DateTime($info['end_date']);
            $days = $start->diff($end)->days + 1;

            // Subtract from user's balance
            mysqli_query($conn, "UPDATE users SET leave_balance = leave_balance - $days WHERE id = $emp_id");
        }
    }

    // Update the leave request record [cite: 12, 73]
    $update = "UPDATE leave_requests SET status='$status', processed_by=$admin_id, admin_comment='$comment' WHERE id=$leave_id";
    
    if (mysqli_query($conn, $update)) {
        write_log("Processed leave ID $leave_id as $status"); // [cite: 13]
        header("Location: manage.php?processed=" . $status);
        exit();
    }
}

// 5. START UI RENDERING [cite: 11, 94]
require_once '../../includes/header.php'; 
?>

<style>
    .manage-wrapper { padding: 30px; background: #f8fafd; min-height: 100vh; }
    .status-card { background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 25px; border: none; }
    .emp-info { display: flex; align-items: center; gap: 12px; }
    .emp-avatar { width: 40px; height: 40px; background: #edf2f7; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #4a5568; }
    .leave-tag { font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; }
    .tag-annual { background: #ebf8ff; color: #3182ce; }
    .tag-sick { background: #fff5f5; color: #e53e3e; }
    .tag-casual { background: #faf5ff; color: #805ad5; }
    .action-input { padding: 10px; border: 2px solid #edf2f7; border-radius: 8px; font-size: 13px; transition: 0.3s; }
    .action-input:focus { border-color: #667eea; outline: none; }
    .btn-approve { background: #48bb78; color: white; border: none; padding: 10px 15px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.2s; }
    .btn-approve:hover { background: #38a169; }
    .btn-reject { background: #f56565; color: white; border: none; padding: 10px 15px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.2s; }
    .btn-reject:hover { background: #e53e3e; }
</style>

<div class="manage-wrapper">
    <div class="content-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 28px; font-weight: 700; color: #2d3748;">Leave Approval Center</h1>
        [cite_start]<p style="color: #718096;">Manage employee absences and maintain departmental coverage. [cite: 12, 111]</p>
    </div>

    <div class="status-card">
        <h3 style="margin-top: 0; padding-bottom: 15px; border-bottom: 1px solid #f1f5f9; color: #4a5568;">
            Pending Requests Queue
        </h3>
        
        <table class="admin-table" style="width: 100%; border-collapse: collapse; margin-top: 10px;">
            <thead>
                <tr style="text-align: left; background: #f8fafc;">
                    <th style="padding: 15px; font-size: 12px; color: #94a3b8; text-transform: uppercase;">Employee</th>
                    <th style="padding: 15px; font-size: 12px; color: #94a3b8; text-transform: uppercase;">Type & Dates</th>
                    <th style="padding: 15px; font-size: 12px; color: #94a3b8; text-transform: uppercase;">Days</th>
                    <th style="padding: 15px; font-size: 12px; color: #94a3b8; text-transform: uppercase;">Decision Note</th>
                    <th style="padding: 15px; font-size: 12px; color: #94a3b8; text-transform: uppercase; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $pending = mysqli_query($conn, "SELECT l.*, u.username, u.leave_balance 
                                               FROM leave_requests l 
                                               JOIN users u ON l.user_id = u.id 
                                               WHERE l.status = 'pending' 
                                               ORDER BY l.created_at ASC");
                
                if(mysqli_num_rows($pending) == 0): ?>
                    <tr><td colspan="5" style="text-align:center; padding:40px; color:#a0aec0;">🎉 All requests have been processed!</td></tr>
                <?php else:
                    while($p = mysqli_fetch_assoc($pending)): 
                        $start = new DateTime($p['start_date']);
                        $end = new DateTime($p['end_date']);
                        $days = $start->diff($end)->days + 1;
                        $type_class = 'tag-' . strtolower($p['leave_type']);
                    ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 20px;">
                            <div class="emp-info">
                                <div class="emp-avatar"><?php echo strtoupper(substr($p['username'] ?? 'U', 0, 1)); ?></div>
                                <div>
                                    <span style="display: block; font-weight: 700; color: #2d3748;"><?php echo htmlspecialchars($p['username']); ?></span>
                                    <small style="color: #718096;">Bal: <strong><?php echo $p['leave_balance']; ?> days</strong></small>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 20px;">
                            <span class="leave-tag <?php echo $type_class; ?>"><?php echo htmlspecialchars($p['leave_type']); ?></span>
                            <div style="margin-top: 5px; font-size: 13px; color: #4a5568;">
                                <?php echo date('M d', strtotime($p['start_date'])); ?> ➔ <?php echo date('M d, Y', strtotime($p['end_date'])); ?>
                            </div>
                        </td>
                        <td style="padding: 20px;">
                            <span style="font-size: 18px; font-weight: 800; color: #2d3748;"><?php echo $days; ?></span>
                        </td>
                        <td style="padding: 20px;" colspan="2">
                            <form method="POST" style="display: flex; gap: 10px; justify-content: flex-end; align-items: center;">
                                <input type="hidden" name="leave_id" value="<?php echo $p['id']; ?>">
                                <input type="text" name="comment" class="action-input" placeholder="Feedback..." style="flex: 1; max-width: 250px;">
                                <button type="submit" name="status" value="approved" class="btn-approve">Approve</button>
                                <button type="submit" name="status" value="rejected" class="btn-reject">Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; 
                endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('processed')) {
        const status = urlParams.get('processed');
        Swal.fire({
            icon: status === 'approved' ? 'success' : 'info',
            title: status.charAt(0).toUpperCase() + status.slice(1) + '!',
            text: 'Request updated and recorded. [cite: 13]',
            timer: 2500,
            showConfirmButton: false
        });
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});
</script>

<?php include '../../includes/footer.php'; ?>