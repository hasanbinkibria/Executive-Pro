<?php 
// 1. DATABASE & LOGIC FIRST
require_once '../config.php'; 
require_once '../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Only SuperAdmin (Role 1) can access
if ($_SESSION['role_id'] != 1) { die("Unauthorized Access"); }

// HANDLE THE TOGGLE ACTION
if (isset($_GET['mid'])) {
    $mid = (int)$_GET['mid'];
    mysqli_query($conn, "UPDATE modules SET is_enabled = NOT is_enabled WHERE id = $mid");
    header("Location: manage_features.php");
    exit();
}

// 2. VISUALS START
require_once '../includes/header.php'; 
?>

<div class="admin-wrapper">
    <div class="content-header">
        <h1>Global Feature Management</h1>
        <p>Control system modules and behavioral features (like Admin Overrides) here.</p>
    </div>

    <div class="dashboard-grid">
        <?php 
        $res = mysqli_query($conn, "SELECT * FROM modules ORDER BY module_name ASC");
        while($m = mysqli_fetch_assoc($res)):
            $status_color = $m['is_enabled'] ? '#2ecc71' : '#e74c3c';
        ?>
        <div class="card" style="display:flex; justify-content:space-between; align-items:center; border-left: 5px solid <?php echo $status_color; ?>;">
            <div>
                <h3 style="margin:0;"><?php echo $m['module_name']; ?></h3>
                <span style="color:<?php echo $status_color; ?>; font-size:12px; font-weight:bold;">
                    <?php echo $m['is_enabled'] ? '● ENABLED' : '○ DISABLED'; ?>
                </span>
            </div>
            
            <a href="?mid=<?php echo $m['id']; ?>" class="page-btn" style="background:<?php echo $status_color; ?>; text-decoration:none; min-width:100px; text-align:center;">
                <?php echo $m['is_enabled'] ? 'Disable' : 'Enable'; ?>
            </a>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>