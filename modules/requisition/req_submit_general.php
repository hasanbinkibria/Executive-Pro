<?php 
/**
 * GENERAL REQUISITION SUBMISSION PAGE
 * File: req_submit_general.php
 * Project: Executive Pro
 */

// 1. Initialize Buffering and Core Requirements
ob_start(); 
date_default_timezone_set('Asia/Dhaka');
require_once '../../config.php'; 
require_once '../../includes/functions.php'; 

if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 2. PERMISSION GUARD: Check for 'submit_requisition'
if (!has_permission('submit_requisition')) {
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'>
            <h1 style='color:#e74a3b;'>403 Access Denied</h1>
            <p>You do not have the 'submit_requisition' permission required to request items.</p>
            <a href='../../dashboard.php' style='color:#4e73df;'>Return to Dashboard</a>
         </div>");
}

$user_id = $_SESSION['user_id'];
$error_msg = "";
$success_msg = "";

// 3. LOGIC PROCESSOR: Handle Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_req'])) {
    $item_id = (int)$_POST['item_id'];
    $qty = (int)$_POST['quantity'];

    // Stock Validation
    $check_q = "SELECT quantity, item_name FROM inventory WHERE id = $item_id";
    $check_res = mysqli_query($conn, $check_q);
    $item = mysqli_fetch_assoc($check_res);

    if ($qty > $item['quantity']) {
        $error_msg = "Insufficient stock! Only " . $item['quantity'] . " available for " . $item['item_name'] . ".";
    } else {
        // Prepare Statement for Security
        $ins_sql = "INSERT INTO requisitions (user_id, item_id, quantity, status) VALUES (?, ?, ?, 'pending')";
        $stmt = $conn->prepare($ins_sql);
        $stmt->bind_param("iii", $user_id, $item_id, $qty);
        
        if ($stmt->execute()) {
            write_log("Requested " . $qty . "x " . $item['item_name']);
            $success_msg = "Requisition for " . $item['item_name'] . " submitted successfully!";
        } else {
            $error_msg = "System error. Please try again later.";
        }
        $stmt->close();
    }
}

// 4. START UI RENDERING
require_once '../../includes/header.php'; 
?>

<style>
    :root {
        --primary-blue: #4e73df;
        --success-green: #1cc88a;
        --danger-red: #e74a3b;
        --dark-slate: #2e384d;
        --light-bg: #f8f9fc;
    }

    .general-req-wrapper {
        padding: 40px;
        background-color: var(--light-bg);
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
    }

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

    .btn-submit {
        background: var(--primary-blue);
        color: white;
        border: none;
        padding: 15px;
        border-radius: 12px;
        font-weight: 800;
        width: 100%;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(78,115,223,0.3);
        transition: 0.3s;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        background: #2e59d9;
    }
</style>

<div class="general-req-wrapper">
    <div class="content-header" style="margin-bottom: 40px;">
        <h1 style="font-size: 2.2rem; font-weight: 800; color: #1e293b; margin:0;">Resource Request</h1>
        <p style="color: #64748b; font-size: 1.1rem; margin-top: 5px;">Submit new requisitions and track their status in real-time.</p>
    </div>

    <div style="display: grid; grid-template-columns: 400px 1fr; gap: 30px;">
        
        <div class="hq-card">
            <div class="hq-card-header">
                <span style="font-size: 1.5rem;">✍️</span>
                <h2>New Requisition</h2>
            </div>

            <?php if ($error_msg) echo "<div style='background:#fff5f5; color:#c53030; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:600;'>⚠️ $error_msg</div>"; ?>
            <?php if ($success_msg) echo "<div style='background:#f0fff4; color:#2f855a; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:600;'>✅ $success_msg</div>"; ?>

            <form method="POST">
                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-weight: 700; color: #4a5568; margin-bottom: 8px; font-size: 0.85rem;">AVAILABLE RESOURCE</label>
                    <select name="item_id" class="form-control-hq" required>
                        <option value="">Choose an item...</option>
                        <?php 
                        $inv_q = "SELECT id, item_name, quantity FROM inventory WHERE quantity > 0 ORDER BY item_name ASC";
                        $inv_res = mysqli_query($conn, $inv_q);
                        while ($i = mysqli_fetch_assoc($inv_res)) : ?>
                            <option value="<?php echo $i['id']; ?>"><?php echo htmlspecialchars($i['item_name']); ?> (<?php echo $i['quantity']; ?> in stock)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display:block; font-weight: 700; color: #4a5568; margin-bottom: 8px; font-size: 0.85rem;">QUANTITY REQUIRED</label>
                    <input type="number" name="quantity" class="form-control-hq" min="1" placeholder="Enter numeric amount" required>
                </div>

                <button type="submit" name="submit_req" class="btn-submit">
                    Send Requisition Request
                </button>
            </form>
        </div>

        <div class="hq-card">
            <div class="hq-card-header">
                <span style="font-size: 1.5rem;">📜</span>
                <h2>Personal Request Log</h2>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8fafc; text-align: left;">
                            <th style="padding: 15px; font-size: 12px; color: #64748b; text-transform: uppercase;">Asset Name</th>
                            <th style="padding: 15px; font-size: 12px; color: #64748b; text-transform: uppercase;">Qty</th>
                            <th style="padding: 15px; font-size: 12px; color: #64748b; text-transform: uppercase;">Status</th>
                            <th style="padding: 15px; font-size: 12px; color: #64748b; text-transform: uppercase;">Feedback</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $hist_sql = "SELECT r.*, i.item_name FROM requisitions r 
                                     JOIN inventory i ON r.item_id = i.id 
                                     WHERE r.user_id = $user_id 
                                     ORDER BY r.id DESC LIMIT 10";
                        $hist_res = mysqli_query($conn, $hist_sql);

                        if (mysqli_num_rows($hist_res) == 0) {
                            echo "<tr><td colspan='4' style='text-align:center; padding:30px; color:#94a3b8;'>No requests found in your history.</td></tr>";
                        }

                        while ($h = mysqli_fetch_assoc($hist_res)) :
                            $status_class = "pill-" . $h['status'];
                        ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 18px;"><strong><?php echo htmlspecialchars($h['item_name']); ?></strong></td>
                                <td style="padding: 18px; font-weight: 600;"><?php echo $h['quantity']; ?></td>
                                <td style="padding: 18px;">
                                    <span class="status-pill <?php echo $status_class; ?>">
                                        <?php echo $h['status']; ?>
                                    </span>
                                </td>
                                <td style="padding: 18px;">
                                    <span style="font-size: 12px; color: #94a3b8; font-style: italic;">
                                        <?php echo $h['admin_comment'] ?: 'Awaiting review...'; ?>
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

<?php include '../../includes/footer.php'; ob_end_flush(); ?>