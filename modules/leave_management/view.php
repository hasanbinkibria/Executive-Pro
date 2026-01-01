<?php 
require_once '../../includes/header.php'; 

// 1. Permission Guard - KEPT
if (!has_permission('view_leave_management')) {
    die("<div class='card' style='text-align:center;'><h2>Access Denied</h2><p>You need 'view_leave_management' permission.</p></div>");
}

$uid = $_SESSION['user_id'];

// 2. Fetch User's current leave balance - KEPT
$user_q = mysqli_query($conn, "SELECT leave_balance FROM users WHERE id = $uid");
$user_data = mysqli_fetch_assoc($user_q);
$current_balance = $user_data['leave_balance'] ?? 0;

// 3. Handle New Application - KEPT & UPDATED REDIRECTS FOR POPUPS
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['apply_leave'])) {
    $type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $days_requested = $start->diff($end)->days + 1;

    if ($days_requested > $current_balance && $type != 'Sick') {
        $error_popup = "Insufficient Balance! You requested $days_requested days but only have $current_balance left.";
    } else {
        $sql = "INSERT INTO leave_requests (user_id, leave_type, start_date, end_date, reason, status) VALUES (?, ?, ?, ?, ?, 'pending')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issss", $uid, $type, $start_date, $end_date, $reason);
        
        if ($stmt->execute()) {
            write_log("Applied for $type leave ($days_requested days)");
            echo "<script>window.location.href='view.php?success=1';</script>";
            exit();
        }
    }
}
?>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --glass-bg: rgba(255, 255, 255, 0.9);
    }

    .leave-wrapper { padding: 25px; background: #f4f7f6; min-height: 100vh; }

    /* Modern Balance Header */
    .balance-hero {
        background: var(--primary-gradient);
        border-radius: 16px;
        padding: 40px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(118, 75, 162, 0.2);
    }

    .balance-info h2 { font-size: 28px; margin: 0; font-weight: 700; }
    .balance-info p { opacity: 0.8; margin: 5px 0 0; font-size: 16px; }
    
    .balance-display {
        text-align: center;
        background: rgba(255,255,255,0.15);
        padding: 20px 40px;
        border-radius: 12px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.2);
    }

    .balance-num { font-size: 48px; font-weight: 800; display: block; line-height: 1; }
    .balance-label { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; opacity: 0.9; }

    /* Form and Table Layout */
    .content-grid {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 25px;
    }

    .glass-card {
        background: #fff;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        border: 1px solid #edf2f7;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Form Styling */
    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; font-size: 13px; font-weight: 600; color: #4a5568; margin-bottom: 8px; }
    
    .custom-input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.3s;
        box-sizing: border-box;
    }

    .custom-input:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    /* Status Badges */
    .badge {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .badge-pending { background: #fffaf0; color: #b7791f; border: 1px solid #fbd38d; }
    .badge-approved { background: #f0fff4; color: #2f855a; border: 1px solid #9ae6b4; }
    .badge-rejected { background: #fff5f5; color: #c53030; border: 1px solid #feb2b2; }

</style>

<div class="leave-wrapper">
    <div class="balance-hero">
        <div class="balance-info">
            <h2>Time Off Overview</h2>
            <p>Track and manage your employee leave requests.</p>
        </div>
        <div class="balance-display">
            <span class="balance-num"><?php echo $current_balance; ?></span>
            <span class="balance-label">Days Available</span>
        </div>
    </div>

    <div class="content-grid">
        <div class="glass-card">
            <div class="section-title">✍️ New Request</div>
            <form method="POST">
                <div class="form-group">
                    <label>LEAVE TYPE</label>
                    <select name="leave_type" class="custom-input" required>
                        <option value="Annual">Annual Leave</option>
                        <option value="Casual">Casual Leave</option>
                        <option value="Sick">Sick Leave</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>START DATE</label>
                    <input type="date" name="start_date" class="custom-input" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label>END DATE</label>
                    <input type="date" name="end_date" class="custom-input" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label>REASON</label>
                    <textarea name="reason" class="custom-input" rows="4" placeholder="Briefly describe your reason..." required></textarea>
                </div>

                <button type="submit" name="apply_leave" class="page-btn" style="width:100%; padding: 14px; background: var(--primary-gradient); color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer;">
                    Submit Application
                </button>
            </form>
        </div>

        <div class="glass-card">
            <div class="section-title">📜 My Leave History</div>
            <table class="admin-table">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th style="padding: 15px;">LEAVE TYPE</th>
                        <th style="padding: 15px;">PERIOD</th>
                        <th style="padding: 15px;">STATUS</th>
                        <th style="padding: 15px;">ADMIN FEEDBACK</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $res = mysqli_query($conn, "SELECT * FROM leave_requests WHERE user_id = $uid ORDER BY id DESC");
                    if(mysqli_num_rows($res) == 0) echo "<tr><td colspan='4' style='text-align:center; padding:30px; color:#a0aec0;'>No history found.</td></tr>";
                    while($row = mysqli_fetch_assoc($res)): 
                    ?>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px;">
                            <span style="font-weight: 700; color: #2d3748;"><?php echo $row['leave_type']; ?></span>
                            <div style="font-size: 11px; color: #94a3b8; margin-top: 2px;">Applied on <?php echo date('M d, Y', strtotime($row['created_at'])); ?></div>
                        </td>
                        <td style="padding: 15px; color: #4a5568; font-size: 13px;">
                            <?php echo date('M d', strtotime($row['start_date'])); ?> - <?php echo date('M d, Y', strtotime($row['end_date'])); ?>
                        </td>
                        <td style="padding: 15px;">
                            <span class="badge badge-<?php echo $row['status']; ?>">
                                <?php echo strtoupper($row['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 15px;">
                            <div style="font-size: 12px; color: #718096; font-style: italic;">
                                <?php echo $row['admin_comment'] ?: 'Awaiting review...'; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    // Success Popup
    if (urlParams.has('success')) {
        Swal.fire({
            icon: 'success',
            title: 'Request Received!',
            text: 'Your leave application has been submitted successfully.',
            timer: 3000,
            showConfirmButton: false
        });
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    // Manual Logic Error Popup (Insufficient Balance)
    <?php if(isset($error_popup)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Action Denied',
            text: '<?php echo $error_popup; ?>',
            confirmButtonColor: '#764ba2'
        });
    <?php endif; ?>
});
</script>

<?php include '../../includes/footer.php'; ?>