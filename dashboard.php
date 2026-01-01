<?php 
require_once 'includes/header.php'; 

// Fetch Stats for Widgets
$total_stock = mysqli_query($conn, "SELECT COUNT(*) as count FROM inventory")->fetch_assoc()['count'];
$low_stock = mysqli_query($conn, "SELECT COUNT(*) as count FROM inventory WHERE quantity <= threshold")->fetch_assoc()['count'];
$pending_reqs = mysqli_query($conn, "SELECT COUNT(*) as count FROM requisitions WHERE status = 'pending'")->fetch_assoc()['count'];
$pending_leaves = mysqli_query($conn, "SELECT COUNT(*) as count FROM leave_requests WHERE status = 'pending'")->fetch_assoc()['count'];
?>

<div class="admin-wrapper">
    <div class="content-header">
        <h1>Welcome, <?php echo $_SESSION['username']; ?></h1>
        <p>ExecutivePro Overview for <?php echo date('l, d F Y'); ?></p>
    </div>

    <div class="dashboard-grid" style="margin-bottom: 30px;">
        <div class="card" style="border-left: 5px solid #3498db;">
            <small style="color: #7f8c8d; text-transform: uppercase;">Total Items</small>
            <h2 style="margin: 5px 0;"><?php echo $total_stock; ?></h2>
        </div>

        <div class="card" style="border-left: 5px solid #e74c3c;">
            <small style="color: #7f8c8d; text-transform: uppercase;">Low Stock Alerts</small>
            <h2 style="margin: 5px 0; color: #e74c3c;"><?php echo $low_stock; ?></h2>
        </div>

        <?php if (has_permission('approve_requisition')): ?>
        <div class="card" style="border-left: 5px solid #f1c40f;">
            <small style="color: #7f8c8d; text-transform: uppercase;">Pending Requisitions</small>
            <h2 style="margin: 5px 0;"><?php echo $pending_reqs; ?></h2>
        </div>
        <?php endif; ?>

        <?php if (has_permission('approve_leave')): ?>
        <div class="card" style="border-left: 5px solid #2ecc71;">
            <small style="color: #7f8c8d; text-transform: uppercase;">Pending Leaves</small>
            <h2 style="margin: 5px 0;"><?php echo $pending_leaves; ?></h2>
        </div>
        <?php endif; ?>
    </div>

    <div class="dashboard-grid">
        <div class="card" style="grid-column: span 2;">
            <h3 class="panel-title">Your Recent Activity</h3>
            <table class="admin-table">
                <thead>
                    <tr><th>Action</th><th>Timestamp</th><th>IP Address</th></tr>
                </thead>
                <tbody>
                    <?php 
                    $uid = $_SESSION['user_id'];
                    $logs = mysqli_query($conn, "SELECT * FROM logs WHERE user_id = $uid ORDER BY id DESC LIMIT 5");
                    while($l = mysqli_fetch_assoc($logs)): ?>
                    <tr>
                        <td><?php echo $l['action_desc']; ?></td>
                        <td><?php echo date('H:i, M d', strtotime($l['created_at'])); ?></td>
                        <td><small><?php echo $l['ip_address']; ?></small></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- <div class="card">
            <h3 class="panel-title">Quick Actions</h3>
            <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 15px;">
                <a href="modules/requisition/submit.php" class="page-btn" style="text-align: center;">New Requisition</a>
                <a href="modules/leave_request.php" class="page-btn" style="text-align: center; background: #9b59b6;">Request Leave</a>
                <?php if($_SESSION['role_id'] == 1): ?>
                    <a href="modules/admin.php" class="page-btn" style="text-align: center; background: #2c3e50;">System Admin</a>
                <?php endif; ?>
            </div>
        </div> -->
    </div>
</div>

<?php include 'includes/footer.php'; ?>