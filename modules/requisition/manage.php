<?php 
ob_start(); // Start buffering output
/**
 * REQUISITION MANAGEMENT SYSTEM
 * High-Fidelity Enterprise Edition
 */
require_once '../../includes/header.php'; 

// --- 1. SESSION & PERMISSION SECURITY (PRESERVED) ---
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

if (!has_permission('approve_requisition')) {
    echo "<div class='admin-wrapper' style='display:flex; justify-content:center; align-items:center; min-height:80vh;'>";
    echo "  <div class='card' style='border-top:10px solid #e74c3c; text-align:center; padding:50px; border-radius:20px; box-shadow:0 15px 35px rgba(0,0,0,0.1); max-width:600px;'>";
    echo "      <h1 style='color:#c53030; font-size:3rem; margin-bottom:10px;'>403</h1>";
    echo "      <h2 style='color:#2d3748;'>Unauthorized Access</h2>";
    echo "      <p style='color:#718096; margin-bottom:30px;'>You do not have the 'approve_requisition' permission required to access this command center.</p>";
    echo "      <a href='../../dashboard.php' class='page-btn' style='background:#2d3748; padding:12px 30px; border-radius:8px; text-decoration:none;'>Return to Dashboard</a>";
    echo "  </div>";
    echo "</div>";
    include '../../includes/footer.php';
    exit();
}

// --- 2. ADMIN PROCESSOR: APPROVE / REJECT LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['process_req'])) {
    $req_id = (int)$_POST['req_id'];
    $action = $_POST['action']; // 'approved' or 'rejected'
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $admin_id = $_SESSION['user_id'];

    if ($action == 'approved') {
        // Fetch details for deduction
        $details_query = "SELECT item_id, quantity FROM requisitions WHERE id = $req_id";
        $details_res = mysqli_query($conn, $details_query);
        $details = mysqli_fetch_assoc($details_res);
        
        $item_id = $details['item_id'];
        $qty = $details['quantity'];

        // Deduct from Stock
        $deduct_sql = "UPDATE inventory SET quantity = quantity - $qty WHERE id = $item_id";
        mysqli_query($conn, $deduct_sql);
    }

    // Update Requisition Status
    $update_sql = "UPDATE requisitions SET 
                   status = '$action', 
                   processed_by = $admin_id, 
                   admin_comment = '$comment' 
                   WHERE id = $req_id";
    
    if (mysqli_query($conn, $update_sql)) {
    write_log("Processed Requisition #$req_id as $action");
    header("Location: manage.php?success=1&status=$action");
    exit();
}
ob_end_flush(); // Send the buffer to the browser
}

// --- 3. USER PROCESSOR: SUBMIT NEW REQUEST ---
$error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_req'])) {
    $item_id = (int)$_POST['item_id'];
    $qty = (int)$_POST['quantity'];
    $user_id = $_SESSION['user_id'];

    // Stock check
    $check_q = "SELECT quantity, item_name FROM inventory WHERE id = $item_id";
    $check_res = mysqli_query($conn, $check_q);
    $item = mysqli_fetch_assoc($check_res);

    if ($qty > $item['quantity']) {
        $error_msg = "Insufficient stock! Only " . $item['quantity'] . " available for " . $item['item_name'];
    } else {
        $ins_sql = "INSERT INTO requisitions (user_id, item_id, quantity, status) VALUES (?, ?, ?, 'pending')";
        $stmt = $conn->prepare($ins_sql);
        $stmt->bind_param("iii", $user_id, $item_id, $qty);
        
        if ($stmt->execute()) {
            write_log("Requested " . $qty . "x " . $item['item_name']);
            $success_msg = "Requisition for " . $item['item_name'] . " submitted successfully!";
        }
        $stmt->close();
    }
}
?>

<style>
    :root {
        --primary-blue: #4e73df;
        --success-green: #1cc88a;
        --danger-red: #e74a3b;
        --dark-slate: #2e384d;
        --light-bg: #f8f9fc;
    }

    .executive-wrapper {
        padding: 40px;
        background-color: var(--light-bg);
        min-height: 100vh;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    /* Card Styling */
    .hq-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        padding: 30px;
        margin-bottom: 30px;
        border: 1px solid #eaecf4;
    }

    .hq-card-header {
        border-bottom: 2px solid #f8f9fc;
        padding-bottom: 20px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .hq-card-header h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--dark-slate);
        margin: 0;
    }

    /* Admin Queue Row Styling */
    .pending-row {
        background: #fff;
        border: 1px solid #e3e6f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: 0.3s;
    }

    .pending-row:hover {
        border-color: var(--primary-blue);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .user-badge {
        width: 45px;
        height: 45px;
        background: #4e73df15;
        color: var(--primary-blue);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
    }

    /* Form & Buttons */
    .form-control-hq {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #eaecf4;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-control-hq:focus {
        border-color: var(--primary-blue);
        outline: none;
        box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1);
    }

    .btn-hq-approve { background: var(--success-green); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; }
    .btn-hq-reject { background: var(--danger-red); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; }

    /* Badges */
    .status-pill {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .pill-pending { background: #fff4e5; color: #b45309; }
    .pill-approved { background: #e6fffa; color: #047481; }
    .pill-rejected { background: #fff5f5; color: #c53030; }
</style>

<div class="executive-wrapper">
    <div class="content-header" style="margin-bottom: 40px;">
        <h1 style="font-size: 2.2rem; font-weight: 800; color: #1e293b; margin:0;">Requisition Hub</h1>
        <p style="color: #64748b; font-size: 1.1rem; margin-top: 5px;">Enterprise-grade inventory request and approval management.</p>
    </div>

    <div class="hq-card">
        <div class="hq-card-header">
            <span style="font-size: 1.5rem;">🛡️</span>
            <h2>Administrative Processing Queue</h2>
        </div>

        <?php
        $pending_sql = "SELECT r.*, u.username, i.item_name, i.quantity as stock 
                        FROM requisitions r 
                        JOIN users u ON r.user_id = u.id 
                        JOIN inventory i ON r.item_id = i.id 
                        WHERE r.status = 'pending'
                        ORDER BY r.created_at ASC";
        $pending_res = mysqli_query($conn, $pending_sql);

        if (mysqli_num_rows($pending_res) == 0) {
            echo "<div style='text-align:center; padding:50px; color:#94a3b8;'>";
            echo "<img src='https://cdn-icons-png.flaticon.com/512/4076/4076432.png' style='width:80px; opacity:0.3; margin-bottom:20px;'><br>";
            echo "Excellent! No pending requisitions require attention.";
            echo "</div>";
        }

        while ($row = mysqli_fetch_assoc($pending_res)) :
            $is_short = ($row['stock'] < $row['quantity']);
        ?>
            <div class="pending-row" style="<?php echo $is_short ? 'border-left: 5px solid var(--danger-red);' : ''; ?>">
                <div style="display: flex; align-items: center; gap: 20px; flex: 1;">
                    <div class="user-badge"><?php echo strtoupper(substr($row['username'], 0, 1)); ?></div>
                    <div>
                        <span style="display: block; font-weight: 700; color: var(--dark-slate); font-size: 1.05rem;"><?php echo $row['username']; ?></span>
                        <span style="color: #64748b; font-size: 0.9rem;">Requested <strong><?php echo $row['item_name']; ?></strong> (×<?php echo $row['quantity']; ?>)</span>
                    </div>
                </div>

                <div style="flex: 0.5; text-align: center;">
                    <span style="display:block; font-size: 11px; color: #94a3b8; font-weight: 700;">INVENTORY STATUS</span>
                    <?php if ($is_short) : ?>
                        <span style="color: var(--danger-red); font-weight: 800; font-size: 0.9rem;">SHORTAGE: <?php echo $row['stock']; ?> AVAILABLE</span>
                    <?php else : ?>
                        <span style="color: var(--success-green); font-weight: 800; font-size: 0.9rem;">READY: <?php echo $row['stock']; ?> IN STOCK</span>
                    <?php endif; ?>
                </div>

                <div style="flex: 1.5;">
                    <form method="POST" style="display: flex; gap: 12px; justify-content: flex-end; align-items: center;">
                        <input type="hidden" name="req_id" value="<?php echo $row['id']; ?>">
                        <input type="text" name="comment" class="form-control-hq" placeholder="Admin Feedback / Note" style="max-width: 250px;">
                        
                        <?php if (!$is_short) : ?>
                            <button type="submit" name="action" value="approved" class="btn-hq-approve">Approve</button>
                        <?php endif; ?>
                        
                        <button type="submit" name="action" value="rejected" class="btn-hq-reject">Reject</button>
                        <input type="hidden" name="process_req" value="1">
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
        
        <div class="hq-card">
            <div class="hq-card-header">
                <span style="font-size: 1.5rem;">✍️</span>
                <h2>Create Request</h2>
            </div>

            <?php if ($error_msg) echo "<div style='background:#fff5f5; color:#c53030; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:600;'>⚠️ $error_msg</div>"; ?>
            <?php if ($success_msg) echo "<div style='background:#f0fff4; color:#2f855a; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:600;'>✅ $success_msg</div>"; ?>

            <form method="POST">
                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-weight: 700; color: #4a5568; margin-bottom: 8px; font-size: 0.85rem;">TARGET RESOURCE</label>
                    <select name="item_id" class="form-control-hq" required>
                        <?php 
                        $inv_q = "SELECT id, item_name, quantity FROM inventory WHERE quantity > 0 ORDER BY item_name ASC";
                        $inv_res = mysqli_query($conn, $inv_q);
                        while ($i = mysqli_fetch_assoc($inv_res)) : ?>
                            <option value="<?php echo $i['id']; ?>"><?php echo $i['item_name']; ?> (<?php echo $i['quantity']; ?> In Stock)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display:block; font-weight: 700; color: #4a5568; margin-bottom: 8px; font-size: 0.85rem;">QUANTITY REQUIRED</label>
                    <input type="number" name="quantity" class="form-control-hq" min="1" placeholder="Enter amount" required>
                </div>

                <button type="submit" name="submit_req" class="page-btn" style="width: 100%; background: var(--primary-blue); padding: 15px; font-weight: 800; border-radius: 12px; box-shadow: 0 4px 15px rgba(78,115,223,0.3);">
                    Broadcast Requisition
                </button>
            </form>
        </div>

        <div class="hq-card">
            <div class="hq-card-header">
                <span style="font-size: 1.5rem;">📜</span>
                <h2>Requisition History Log</h2>
            </div>

            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr style="background: #f8fafc;">
                            <th style="padding: 15px;">Asset Name</th>
                            <th style="padding: 15px;">Qty</th>
                            <th style="padding: 15px;">Status</th>
                            <th style="padding: 15px;">Reviewer</th>
                            <th style="padding: 15px;">Feedback</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $uid = $_SESSION['user_id'];
                        $hist_sql = "SELECT r.*, i.item_name, u.username as admin_name 
                                     FROM requisitions r 
                                     JOIN inventory i ON r.item_id = i.id 
                                     LEFT JOIN users u ON r.processed_by = u.id 
                                     WHERE r.user_id = $uid 
                                     ORDER BY r.id DESC LIMIT 15";
                        $hist_res = mysqli_query($conn, $hist_sql);

                        while ($h = mysqli_fetch_assoc($hist_res)) :
                            $status_class = "pill-" . $h['status'];
                        ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 18px;"><strong><?php echo $h['item_name']; ?></strong></td>
                                <td style="padding: 18px; font-weight: 600;"><?php echo $h['quantity']; ?></td>
                                <td style="padding: 18px;">
                                    <span class="status-pill <?php echo $status_class; ?>">
                                        <?php echo $h['status']; ?>
                                    </span>
                                </td>
                                <td style="padding: 18px; color: #64748b;"><?php echo $h['admin_name'] ?? '<i>Awaiting...</i>'; ?></td>
                                <td style="padding: 18px;">
                                    <span style="font-size: 12px; color: #94a3b8; font-style: italic;">
                                        <?php echo $h['admin_comment'] ?: '—'; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('success')) {
            const status = urlParams.get('status');
            Swal.fire({
                icon: 'success',
                title: 'Transaction ' + (status === 'approved' ? 'Approved' : 'Rejected'),
                text: 'The inventory record and requisition status have been synchronized.',
                confirmButtonColor: '#4e73df',
                timer: 4000
            });
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>