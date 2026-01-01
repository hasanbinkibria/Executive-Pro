<?php 
require_once '../includes/header.php'; 

// DEBUG BLOCK: Remove this after you fix the permissions
// echo "DEBUG: Your Role ID is: " . $_SESSION['role_id']; 

// AUTH CHECK: 
// Allow if Role is 1 (SuperAdmin) OR if they have the 'manage_users' permission
if ($_SESSION['role_id'] != 1 && !has_permission('manage_users')) {
    echo "<div class='card' style='margin: 50px auto; max-width: 500px; text-align: center; border-top: 5px solid red;'>";
    echo "<h2 style='color: #e74c3c;'>Access Denied</h2>";
    echo "<p>Your account (Role ID: ".$_SESSION['role_id'].") is not authorized to override permissions.</p>";
    echo "<p>Please log in as a <strong>SuperAdmin</strong> to grant this power.</p>";
    echo "<a href='../dashboard.php' class='page-btn'>Back to Dashboard</a>";
    echo "</div>";
    include '../includes/footer.php';
    exit();
}

$selected_user = isset($_GET['user_id']) ? (int)$_GET['user_id'] : null;

// SAVE LOGIC
if (isset($_POST['save_user_perms'])) {
    $uid = (int)$_POST['user_id'];
    
    // Clear existing
    mysqli_query($conn, "DELETE FROM user_permissions WHERE user_id = $uid");
    
    if (isset($_POST['perms'])) {
        foreach ($_POST['perms'] as $pid) {
            $perm_id = (int)$pid;
            mysqli_query($conn, "INSERT INTO user_permissions (user_id, permission_id) VALUES ($uid, $perm_id)");
        }
    }
    write_log("Updated special overrides for User ID: $uid");
    echo "<script>alert('Permissions Updated Successfully!'); window.location='user_overrides.php?user_id=$uid';</script>";
}
?>

<div class="admin-wrapper">
    <div class="content-header">
        <h1>Individual User Overrides</h1>
        <p>Grant "Special Case" permissions to specific employees.</p>
    </div>

    <div class="card">
        <form method="GET" style="margin-bottom: 30px; display: flex; align-items: center; gap: 15px;">
            <label><strong>Select User:</strong></label>
            <select name="user_id" onchange="this.form.submit()" class="form-control" style="width: 300px;">
                <option value="">-- Search Employee --</option>
                <?php 
                // Show all users except SuperAdmins
                $users_query = mysqli_query($conn, "SELECT id, username FROM users WHERE role_id != 1 ORDER BY username ASC");
                while($u = mysqli_fetch_assoc($users_query)) {
                    $sel = ($selected_user == $u['id']) ? 'selected' : '';
                    echo "<option value='{$u['id']}' $sel>{$u['username']}</option>";
                }
                ?>
            </select>
        </form>

        <?php if ($selected_user): 
            // Fetch User Details for the header
            $u_info = mysqli_query($conn, "SELECT username FROM users WHERE id = $selected_user")->fetch_assoc();
        ?>
            <h3 style="border-bottom: 2px solid #eee; padding-bottom: 10px;">Managing Permissions for: <span style="color: #3498db;"><?php echo $u_info['username']; ?></span></h3>
            
            <form method="POST">
                <input type="hidden" name="user_id" value="<?php echo $selected_user; ?>">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Capability Name</th>
                            <th>Description</th>
                            <th style="text-align: center;">Grant Access</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Get current overrides
                        $current = [];
                        $c_res = mysqli_query($conn, "SELECT permission_id FROM user_permissions WHERE user_id = $selected_user");
                        while($c = mysqli_fetch_assoc($c_res)) { $current[] = $c['permission_id']; }

                        // Fetch all permissions from your specific table columns
                        $all_p = mysqli_query($conn, "SELECT * FROM permissions");
                        while($p = mysqli_fetch_assoc($all_p)): ?>
                        <tr>
                            <td><code><?php echo $p['permission_key']; ?></code></td>
                            <td><?php echo $p['description']; ?></td>
                            <td style="text-align: center;">
                                <input type="checkbox" name="perms[]" value="<?php echo $p['id']; ?>" 
                                <?php echo in_array($p['id'], $current) ? 'checked' : ''; ?>
                                style="width: 22px; height: 22px; cursor: pointer;">
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <div style="margin-top: 25px;">
                    <button type="submit" name="save_user_perms" class="page-btn">Save Special Permissions</button>
                    <a href="user_overrides.php" class="page-btn" style="background: #95a5a6;">Cancel</a>
                </div>
            </form>
        <?php else: ?>
            <div style="padding: 60px; text-align: center; background: #f9f9f9; border-radius: 10px; border: 2px dashed #ddd;">
                <p style="color: #666; font-size: 16px;">Select an employee from the dropdown above to manage their custom access rights.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>