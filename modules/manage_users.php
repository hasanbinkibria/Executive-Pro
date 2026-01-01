<?php 
require_once '../includes/header.php'; 

// Security: Only SuperAdmin (Role 1) can manage users
if ($_SESSION['role_id'] != 1) { die("Access Denied."); }

// Handle User Creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_user'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role_id = (int)$_POST['role_id'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Encrypt password

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Error: A user with this email already exists.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $username, $email, $password, $role_id);
        if ($stmt->execute()) {
            write_log("Created new user: $username ($email)");
            $success = "User created successfully!";
        }
    }
}

// Handle User Deletion
if (isset($_GET['delete_id'])) {
    $del_id = (int)$_GET['delete_id'];
    if ($del_id != $_SESSION['user_id']) { // Prevent self-deletion
        mysqli_query($conn, "DELETE FROM users WHERE id = $del_id");
        write_log("Deleted User ID: $del_id");
        header("Location: manage_users.php");
        exit();
    }
}
?>

<div class="admin-wrapper">
    <div class="content-header">
        <h1>User & Role Management</h1>
        <p>Control system access levels and register new personnel.</p>
    </div>

    <div class="dashboard-grid">
        <div class="card">
            <h2 class="panel-title">Add New User</h2>
            <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
            <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

            <form method="POST" style="margin-top: 15px;">
                <label>Full Name</label>
                <input type="text" name="username" required class="form-control" style="margin-bottom:15px;">
                
                <label>Email Address</label>
                <input type="email" name="email" required class="form-control" style="margin-bottom:15px;">
                
                <label>Assign Role</label>
                <select name="role_id" class="form-control" style="margin-bottom:15px;">
                    <?php 
                    $roles = mysqli_query($conn, "SELECT * FROM roles");
                    while($r = mysqli_fetch_assoc($roles)) echo "<option value='{$r['id']}'>{$r['role_name']}</option>";
                    ?>
                </select>

                <label>Initial Password</label>
                <input type="password" name="password" required class="form-control" style="margin-bottom:20px;">

                <button type="submit" name="create_user" class="page-btn" style="width:100%;">Register User</button>
            </form>
        </div>

        <div class="card" style="grid-column: span 2;">
            <h2 class="panel-title">Existing Personnel</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $users = mysqli_query($conn, "SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id");
                    while($u = mysqli_fetch_assoc($users)):
                    ?>
                    <tr>
                        <td><strong><?php echo $u['username']; ?></strong></td>
                        <td><?php echo $u['email']; ?></td>
                        <td><span class="status-indicator status-on"><?php echo $u['role_name']; ?></span></td>
                        <td>
                            <?php if($u['id'] != $_SESSION['user_id']): ?>
                                <a href="manage_users.php?delete_id=<?php echo $u['id']; ?>" class="toggle-link" style="color:red; border-color:red;" onclick="return confirm('Permanently delete this user?')">Delete</a>
                            <?php else: ?>
                                <small style="color:#aaa;">(You)</small>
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