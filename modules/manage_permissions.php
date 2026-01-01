<?php 
require_once '../includes/header.php'; 

if ($_SESSION['role_id'] != 1) { die("Access Denied"); }

$active_role = isset($_GET['role_id']) ? (int)$_GET['role_id'] : null;

// SAVE LOGIC
if (isset($_POST['save_matrix'])) {
    $role_id = (int)$_POST['role_id'];
    // Clear existing to prevent duplicates
    mysqli_query($conn, "DELETE FROM role_permissions WHERE role_id = $role_id");
    
    if (isset($_POST['perms'])) {
        foreach ($_POST['perms'] as $perm_id) {
            $pid = (int)$perm_id;
            mysqli_query($conn, "INSERT INTO role_permissions (role_id, permission_id) VALUES ($role_id, $pid)");
        }
    }
    echo "<script>alert('Permissions Updated!'); window.location='manage_permissions.php?role_id=$role_id';</script>";
}
?>

<div class="admin-wrapper">
    <div class="card">
        <h2>Role Permission Matrix</h2>
        <form method="GET" style="margin-bottom: 20px;">
            <label>Select Role to Configure:</label>
            <select name="role_id" onchange="this.form.submit()" class="form-control" style="width: auto; display: inline-block;">
                <option value="">-- Select Role --</option>
                <?php 
                $roles = mysqli_query($conn, "SELECT * FROM roles WHERE id > 1");
                while($r = mysqli_fetch_assoc($roles)) {
                    $sel = ($active_role == $r['id']) ? 'selected' : '';
                    echo "<option value='{$r['id']}' $sel>{$r['role_name']}</option>";
                }
                ?>
            </select>
        </form>

        <?php if ($active_role): ?>
        <form method="POST">
            <input type="hidden" name="role_id" value="<?php echo $active_role; ?>">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Capability (Key)</th>
                        <th>Description</th>
                        <th style="text-align: center;">Grant Access</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Get currently assigned permissions for this role
                    $assigned = [];
                    $check = mysqli_query($conn, "SELECT permission_id FROM role_permissions WHERE role_id = $active_role");
                    while($row = mysqli_fetch_assoc($check)) { $assigned[] = $row['permission_id']; }

                    // Fetch all available permissions from your table
                    $all_p = mysqli_query($conn, "SELECT * FROM permissions");
                    while($p = mysqli_fetch_assoc($all_p)): ?>
                    <tr>
                        <td><code><?php echo $p['permission_key']; ?></code></td>
                        <td><?php echo $p['description']; ?></td>
                        <td style="text-align: center;">
                            <input type="checkbox" name="perms[]" value="<?php echo $p['id']; ?>" 
                            <?php echo in_array($p['id'], $assigned) ? 'checked' : ''; ?>
                            style="width: 20px; height: 20px; cursor: pointer;">
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <button type="submit" name="save_matrix" class="page-btn" style="margin-top: 20px;">Save Role Permissions</button>
        </form>
        <?php endif; ?>
    </div>
</div>