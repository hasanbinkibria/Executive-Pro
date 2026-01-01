<?php 
require_once '../includes/header.php'; 

// Only SuperAdmin can create new roles
if ($_SESSION['role_id'] != 1) { 
    die("Unauthorized Access"); 
}

// 1. Handle New Role Creation
if (isset($_POST['create_role'])) {
    $role_name = mysqli_real_escape_string($conn, $_POST['role_name']);
    
    // Check if role already exists
    $check = mysqli_query($conn, "SELECT id FROM roles WHERE role_name = '$role_name'");
    if (mysqli_num_rows($check) > 0) {
        $error = "This role already exists.";
    } else {
        $sql = "INSERT INTO roles (role_name) VALUES ('$role_name')";
        if (mysqli_query($conn, $sql)) {
            write_log("Created new system role: $role_name");
            $success = "Role '$role_name' created successfully!";
        }
    }
}

// 2. Handle Role Deletion (Optional)
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id > 2) { // Prevent deleting SuperAdmin (1) or Admin (2)
        mysqli_query($conn, "DELETE FROM roles WHERE id = $id");
        header("Location: manage_roles.php");
        exit();
    }
}
?>

<div class="admin-wrapper">
    <div class="content-header">
        <h1>System Role Management</h1>
        <p>Define the organizational structure. Once created, assign permissions in the Role Matrix.</p>
    </div>

    <div class="dashboard-grid">
        <div class="card">
            <h3 class="panel-title">Add New Position</h3>
            <?php if(isset($success)) echo "<p style='color:green; font-weight:bold;'>$success</p>"; ?>
            <?php if(isset($error)) echo "<p style='color:red; font-weight:bold;'>$error</p>"; ?>

            <form method="POST">
                <div style="margin-bottom: 15px;">
                    <label>Role Name</label>
                    <input type="text" name="role_name" placeholder="e.g. Finance Manager" class="form-control" required style="margin-top:5px;">
                </div>
                <button type="submit" name="create_role" class="page-btn" style="width:100%;">Create Role</button>
            </form>
        </div>

        <div class="card" style="grid-column: span 2;">
            <h3 class="panel-title">Existing Roles</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Role Name</th>
                        <th>User Count</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $res = mysqli_query($conn, "SELECT r.*, (SELECT COUNT(*) FROM users WHERE role_id = r.id) as ucount FROM roles r");
                    while($row = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td><strong><?php echo $row['role_name']; ?></strong></td>
                        <td><?php echo $row['ucount']; ?> Users</td>
                        <td style="text-align:right;">
                            <a href="manage_permissions.php?role_id=<?php echo $row['id']; ?>" class="toggle-link" style="color:#3498db; text-decoration:none; margin-right:10px;">Set Permissions</a>
                            <?php if($row['id'] > 2): ?>
                                <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this role? Users assigned to it will lose access.')" style="color:#e74c3c; text-decoration:none;">Delete</a>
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