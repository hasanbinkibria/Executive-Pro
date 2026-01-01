<?php 
require_once '../../includes/header.php'; 

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_req'])) {
    $item_id = (int)$_POST['item_id'];
    $qty = (int)$_POST['quantity'];
    $user_id = $_SESSION['user_id'];

    $stock_check = mysqli_query($conn, "SELECT quantity, item_name FROM inventory WHERE id = $item_id");
    $item = mysqli_fetch_assoc($stock_check);

    if ($qty > $item['quantity']) {
        $error = "Insufficient stock! Only " . $item['quantity'] . " available.";
    } else {
        $stmt = $conn->prepare("INSERT INTO requisitions (user_id, item_id, quantity, status) VALUES (?, ?, ?, 'pending')");
        $stmt->bind_param("iii", $user_id, $item_id, $qty);
        if ($stmt->execute()) {
            write_log("Requested " . $qty . "x " . $item['item_name']);
            $success = "Requisition submitted successfully!";
        }
    }
}

$inventory = mysqli_query($conn, "SELECT * FROM inventory WHERE quantity > 0 ORDER BY item_name ASC");
?>

<style>
    :root {
        --primary: #4e73df;
        --success: #1cc88a;
        --warning: #f6c23e;
        --danger: #e74a3b;
        --dark: #2e384d;
        --bg: #f8f9fc;
    }

    .req-wrapper { padding: 30px; background: var(--bg); min-height: 100vh; font-family: 'Inter', sans-serif; }
    
    /* Card Design */
    .req-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border: none;
        padding: 25px;
        margin-bottom: 25px;
    }

    .panel-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Form Elements */
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; margin-bottom: 8px; font-weight: 600; color: #4a5568; font-size: 0.9rem; }
    
    .custom-input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        transition: 0.3s;
        box-sizing: border-box;
    }

    .custom-input:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
    }

    /* Status Badges */
    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .badge-pending { background: #fff4e5; color: #b45309; }
    .badge-approved { background: #e6fffa; color: #047481; }
    .badge-rejected { background: #fff5f5; color: #c53030; }

    .submit-btn {
        background: var(--primary);
        color: white;
        border: none;
        padding: 14px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
        transition: 0.2s;
    }

    .submit-btn:hover { background: #2e59d9; transform: translateY(-1px); }

    /* Table Improvements */
    .hq-table { width: 100%; border-collapse: collapse; }
    .hq-table th { 
        text-align: left; 
        padding: 15px; 
        background: #f8fafc; 
        color: #64748b; 
        font-size: 0.8rem; 
        text-transform: uppercase; 
        letter-spacing: 1px; 
    }
    .hq-table td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: #475569; }
</style>

<div class="req-wrapper">
    <div class="content-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 1.75rem; font-weight: 800; color: var(--dark);">Item Requisition</h1>
        <p style="color: #718096;">Create and track supply requests from central inventory.</p>
    </div>

    <div class="dashboard-grid" style="display: grid; grid-template-columns: 350px 1fr; gap: 30px;">
        
        <div class="req-card">
            <h2 class="panel-title"><span>✍️</span> New Request</h2>
            
            <?php if(isset($error)): ?>
                <div style="background: #fff5f5; color: #c53030; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 0.85rem; font-weight: 600;">
                    ⚠️ <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if(isset($success)): ?>
                <div style="background: #f0fff4; color: #2f855a; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 0.85rem; font-weight: 600;">
                    ✅ <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Target Resource</label>
                    <select name="item_id" class="custom-input" required>
                        <option value="">Choose an item...</option>
                        <?php while($row = mysqli_fetch_assoc($inventory)): ?>
                            <option value="<?php echo $row['id']; ?>">
                                <?php echo $row['item_name']; ?> (Stock: <?php echo $row['quantity']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Quantity Required</label>
                    <input type="number" name="quantity" min="1" class="custom-input" placeholder="0" required>
                </div>

                <button type="submit" name="submit_req" class="submit-btn">
                    Confirm Requisition
                </button>
            </form>
        </div>

        <div class="req-card">
            <h2 class="panel-title"><span>📜</span> Requisition Log</h2>
            <div style="overflow-x: auto;">
                <table class="hq-table">
                    <thead>
                        <tr>
                            <th>Asset Details</th>
                            <th>Quantity</th>
                            <th>Current Status</th>
                            <th>Reviewer</th>
                            <th>Feedback</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $uid = $_SESSION['user_id'];
                        $history_sql = "SELECT r.*, i.item_name, u.username as admin_name 
                                        FROM requisitions r 
                                        JOIN inventory i ON r.item_id = i.id 
                                        LEFT JOIN users u ON r.processed_by = u.id
                                        WHERE r.user_id = $uid ORDER BY r.id DESC";
                        $history = mysqli_query($conn, $history_sql);
                        
                        while($h = mysqli_fetch_assoc($history)):
                            $status_label = $h['status'];
                            $badge_class = 'badge-' . $status_label;
                        ?>
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: var(--dark);"><?php echo $h['item_name']; ?></div>
                                <div style="font-size: 0.75rem; color: #94a3b8;">Ref: #REQ-<?php echo $h['id']; ?></div>
                            </td>
                            <td><span style="font-weight: 600;"><?php echo $h['quantity']; ?></span></td>
                            <td><span class="badge <?php echo $badge_class; ?>"><?php echo $status_label; ?></span></td>
                            <td style="font-size: 0.85rem;"><?php echo $h['admin_name'] ?? '<span style="color:#cbd5e0">Pending</span>'; ?></td>
                            <td style="max-width: 200px;">
                                <div style="font-size: 0.8rem; color: #718096; font-style: italic;">
                                    <?php echo $h['admin_comment'] ?: 'No comments provided'; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>