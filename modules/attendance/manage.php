<?php 
require_once '../../includes/header.php'; 

// Check for the MANAGE permission
if (!has_permission('manage_attendance')) {
    die("<div class='card'><h2>Access Denied</h2></div>");
}

$search_date = $_GET['date'] ?? date('Y-m-d');
?>

<div class="admin-wrapper">
    <div class="content-header">
        <h1>Company Attendance Logs</h1>
        <form method="GET" style="display:inline-block; margin-top:10px;">
            <input type="date" name="date" value="<?php echo $search_date; ?>" class="form-control" onchange="this.form.submit()">
        </form>
    </div>

    <div class="card wide-panel">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $all_logs = mysqli_query($conn, "SELECT a.*, u.username 
                                                FROM attendance a 
                                                JOIN users u ON a.user_id = u.id 
                                                WHERE a.date = '$search_date'");
                if(mysqli_num_rows($all_logs) == 0) echo "<tr><td colspan='4'>No logs found for this date.</td></tr>";
                
                while($row = mysqli_fetch_assoc($all_logs)): ?>
                <tr>
                    <td><strong><?php echo $row['username']; ?></strong></td>
                    <td><?php echo $row['check_in']; ?></td>
                    <td><?php echo $row['check_out'] ?? '<span style="color:orange;">Active</span>'; ?></td>
                    <td>
                        <span class="status-indicator <?php echo ($row['status']=='Late' ? 'status-off' : 'status-on'); ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>