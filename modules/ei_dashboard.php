<?php 
require_once '../includes/header.php'; 

if (!has_permission('view_tasks') && $_SESSION['role_id'] != 1) {
    die("<div class='card'><h2>Access Denied</h2></div>");
}

/**
 * HELPER: Safely count rows even if a table is temporarily disabled or empty
 */
function safe_count($conn, $table, $condition = "") {
    $check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if(mysqli_num_rows($check) > 0) {
        $res = mysqli_query($conn, "SELECT COUNT(*) as total FROM $table $condition");
        return $res->fetch_assoc()['total'];
    }
    return 0;
}

// --- FETCH DATA MATCHING YOUR SCHEMA ---
$total_users    = safe_count($conn, 'users');
$total_tasks    = safe_count($conn, 'tasks');
$pending_leaves = safe_count($conn, 'leave_requests', "WHERE status = 'pending'");
$total_logs     = safe_count($conn, 'logs'); // Changed to match your table name 'logs'
$pending_reqs   = safe_count($conn, 'requisitions', "WHERE status = 'pending'");
?>

<style>
    .ei-container { padding: 20px; background: #f8fafd; min-height: 100vh; }
    .kpi-grid { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px; }
    .kpi-card { 
        background: #fff; border-radius: 12px; padding: 30px 20px; 
        width: calc(25% - 20px); text-align: center; 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); transition: 0.2s;
    }
    .kpi-card:hover { transform: translateY(-5px); }
    .kpi-number { font-size: 36px; font-weight: 700; color: #1a73e8; display: block; margin-bottom: 10px; }
    .kpi-label { color: #5f6368; font-size: 14px; font-weight: 500; }
    @media (max-width: 1024px) { .kpi-card { width: calc(50% - 20px); } }
    @media (max-width: 600px) { .kpi-card { width: 100%; } }
</style>

<div class="ei-container">
    <div class="content-header">
        <h1>Executive Intelligence Dashboard</h1>
        <p>System-wide analytics using your existing logs and module data.</p>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <span class="kpi-number"><?php echo $total_users; ?></span>
            <span class="kpi-label">Total Users</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-number"><?php echo $total_tasks; ?></span>
            <span class="kpi-label">Total Tasks</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-number"><?php echo $pending_leaves; ?></span>
            <span class="kpi-label">Leave Requests</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-number">0</span>
            <span class="kpi-label">Attendance Records</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-number"><?php echo $pending_reqs; ?></span>
            <span class="kpi-label">Requisitions</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-number"><?php echo $total_logs; ?></span>
            <span class="kpi-label">Activity Logs</span>
        </div>
    </div>

    <?php if($total_logs > 0): ?>
    <div class="card" style="margin-top:30px; border-radius: 12px;">
        <h3 style="padding: 15px 0 10px 15px;">Recent System Activity</h3>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Time</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Fetching using action_desc and ip_address
                $recent = mysqli_query($conn, "SELECT l.*, u.username FROM logs l 
                                                LEFT JOIN users u ON l.user_id = u.id 
                                                ORDER BY l.created_at DESC LIMIT 10");
                while($row = mysqli_fetch_assoc($recent)): ?>
                <tr>
                    <td><small><?php echo date('M d, H:i', strtotime($row['created_at'])); ?></small></td>
                    <td><strong><?php echo $row['username'] ?? 'Guest'; ?></strong></td>
                    <td><?php echo $row['action_desc']; ?></td>
                    <td><code style="font-size: 11px;"><?php echo $row['ip_address']; ?></code></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>