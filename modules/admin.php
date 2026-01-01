<?php 
require_once '../includes/header.php'; 

// 1. Security check
if ($_SESSION['role_id'] != 1) {
    die("Unauthorized Access");
}

// 2. Pagination Configuration
$limit = 10; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Get total logs for pagination math
$count_query = mysqli_query($conn, "SELECT COUNT(id) AS total FROM logs");
$row = mysqli_fetch_assoc($count_query);
$total_results = $row['total'];
$total_pages = ceil($total_results / $limit);

// 3. Handle Module Toggling
if (isset($_GET['toggle_module'])) {
    $m_id = (int)$_GET['toggle_module'];
    mysqli_query($conn, "UPDATE modules SET is_enabled = 1 - is_enabled WHERE id = $m_id");
    write_log("Admin toggled module ID: $m_id");
    header("Location: admin.php?page=$page");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Administration</title>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fa;
            color: #333;
            line-height: 1.6;
        }

        /* Admin Wrapper */
        .admin-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Content Header */
        .content-header {
            margin-bottom: 30px;
            text-align: center;
        }
        .content-header h1 {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .content-header p {
            font-size: 1.1rem;
            color: #7f8c8d;
        }

        /* Card Styles */
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }
        .wide-panel {
            padding: 20px;
        }
        .panel-title {
            font-size: 1.8rem;
            color: #34495e;
            margin-bottom: 20px;
            border-bottom: 2px solid #ecf0f1;
            padding-bottom: 10px;
        }

        /* Module Grid */
        .module-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .module-card {
            border: 1px solid #e1e8ed;
            border-radius: 6px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: box-shadow 0.3s ease;
        }
        .module-card:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        .module-info {
            display: flex;
            flex-direction: column;
        }
        .module-info strong {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }
        .status-indicator {
            font-size: 0.9rem;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        .status-on {
            background-color: #27ae60;
            color: #fff;
        }
        .status-off {
            background-color: #e74c3c;
            color: #fff;
        }
        .toggle-link {
            text-decoration: none;
            background-color: #3498db;
            color: #fff;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
        }
        .toggle-link:hover {
            background-color: #2980b9;
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .admin-table th,
        .admin-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }
        .admin-table th {
            background-color: #34495e;
            color: #fff;
            font-weight: bold;
        }
        .admin-table tr:hover {
            background-color: #f8f9fa;
        }
        .ip-text {
            font-family: monospace;
            font-size: 0.9rem;
        }

        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        .page-btn {
            text-decoration: none;
            background-color: #3498db;
            color: #fff;
            padding: 8px 16px;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        .page-btn:hover {
            background-color: #2980b9;
        }
        .page-info {
            font-size: 1rem;
            color: #7f8c8d;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-wrapper {
                padding: 10px;
            }
            .content-header h1 {
                font-size: 2rem;
            }
            .module-grid {
                grid-template-columns: 1fr;
            }
            .module-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            .admin-table th,
            .admin-table td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="content-header">
            <h1>System Administration</h1>
            <p>Manage global modules and audit system activity.</p>
        </div>

        <div class="card wide-panel">
            <h2 class="panel-title">System Modules</h2>
            <div class="module-grid">
                <?php
                $modules = mysqli_query($conn, "SELECT * FROM modules");
                while($m = mysqli_fetch_assoc($modules)):
                    $status_class = $m['is_enabled'] ? 'status-on' : 'status-off';
                ?>
                <div class="module-card">
                    <div class="module-info">
                        <strong><?php echo $m['module_name']; ?></strong>
                        <span class="status-indicator <?php echo $status_class; ?>">
                            <?php echo $m['is_enabled'] ? 'Active' : 'Disabled'; ?>
                        </span>
                    </div>
                    <a href="admin.php?toggle_module=<?php echo $m['id']; ?>&page=<?php echo $page; ?>" class="toggle-link">
                        <?php echo $m['is_enabled'] ? 'Turn Off' : 'Turn On'; ?>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="card wide-panel">
            <h2 class="panel-title">Audit Trail</h2>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Timestamp</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $log_query = "SELECT l.*, u.username FROM logs l 
                                      LEFT JOIN users u ON l.user_id = u.id 
                                      ORDER BY l.created_at DESC LIMIT $start, $limit";
                        $logs = mysqli_query($conn, $log_query);
                        while($l = mysqli_fetch_assoc($logs)):
                        ?>
                        <tr>
                            <td>#<?php echo $l['id']; ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($l['created_at'])); ?></td>
                            <td><strong><?php echo $l['username'] ?? 'SYSTEM'; ?></strong></td>
                            <td><?php echo $l['action_desc']; ?></td>
                            <td class="ip-text"><?php echo $l['ip_address']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination-container">
                <?php if($page > 1): ?>
                    <a href="admin.php?page=<?php echo $page-1; ?>" class="page-btn">Previous</a>
                <?php endif; ?>

                <span class="page-info">Page <?php echo $page; ?> of <?php echo $total_pages; ?></span>

                <?php if($page < $total_pages): ?>
                    <a href="admin.php?page=<?php echo $page+1; ?>" class="page-btn">Next</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>