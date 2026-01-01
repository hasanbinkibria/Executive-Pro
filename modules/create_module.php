<?php 
require_once '../includes/header.php'; 

// Security: Only SuperAdmin can create new modules
if ($_SESSION['role_id'] != 1) { 
    die("Unauthorized Access"); 
}

// Handle Module Creation
if (isset($_POST['create_module'])) {
    $module_name = mysqli_real_escape_string($conn, $_POST['module_name']);
    
    // 1. Insert into the 'modules' table
    $sql_mod = "INSERT INTO modules (module_name, is_enabled) VALUES ('$module_name', 1)";
    
    if (mysqli_query($conn, $sql_mod)) {
        $module_id = mysqli_insert_id($conn);
        
        // 2. Generate permissions for this module
        // We use 'permission_key' and 'description' to match your DB columns
        $slug = strtolower(str_replace(' ', '_', $module_name));
        
        $perms = [
            "view_" . $slug => "Can view the $module_name module",
            "manage_" . $slug => "Can add or edit data in $module_name"
        ];

        foreach ($perms as $key => $desc) {
            // Updated query to match your actual column names: permission_key and description
            $sql_perm = "INSERT INTO permissions (module_id, permission_key, description) 
                         VALUES ($module_id, '$key', '$desc')";
            
            mysqli_query($conn, $sql_perm);
        }

        write_log("Created new system module: $module_name");
        $success = "Module '$module_name' and its permissions created successfully!";
    } else {
        $error = "Database Error: " . mysqli_error($conn);
    }
}
?>

<div class="admin-wrapper">
    <div class="content-header">
        <h1>Module Factory</h1>
        <p>Dynamically generate new system features and permissions.</p>
    </div>

    <div class="dashboard-grid">
        <div class="card">
            <h3 class="panel-title">Create New Module</h3>
            
            <?php if(isset($success)) echo "<p style='color:green; font-weight:bold;'>$success</p>"; ?>
            <?php if(isset($error)) echo "<p style='color:red; font-weight:bold;'>$error</p>"; ?>

            <form method="POST" style="margin-top: 20px;">
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px;">Module Name</label>
                    <input type="text" name="module_name" placeholder="e.g. Finance" class="form-control" required>
                </div>

                <button type="submit" name="create_module" class="page-btn" style="width: 100%;">Initialize Module</button>
            </form>
            
            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px; font-size: 13px; color: #666;">
                <strong>Note:</strong> Creating a module will automatically generate:
                <ul style="margin-top: 5px;">
                    <li>A global enable/disable switch.</li>
                    <li>View and Manage permissions in the Matrix.</li>
                </ul>
            </div>
        </div>

        <div class="card" style="grid-column: span 2;">
            <h3 class="panel-title">Existing Modules</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Module Name</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $res = mysqli_query($conn, "SELECT * FROM modules");
                    while($m = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td>#<?php echo $m['id']; ?></td>
                        <td><strong><?php echo $m['module_name']; ?></strong></td>
                        <td>
                            <?php if($m['is_enabled']): ?>
                                <span class="status-indicator status-on">Enabled</span>
                            <?php else: ?>
                                <span class="status-indicator status-off">Disabled</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>