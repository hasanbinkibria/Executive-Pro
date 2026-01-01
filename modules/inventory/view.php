<?php 
require_once '../../includes/header.php'; 

// 1. Permission Check
if (!has_permission('view_inventory')) {
    die("<div class='card'><h2>Access Denied</h2><p>You don't have permission to view inventory.</p></div>");
}

// 2. Fetch Data
$query = "SELECT * FROM inventory ORDER BY item_name ASC";
$result = mysqli_query($conn, $query);

// 3. Stats for Header Cards
$total_items = mysqli_num_rows($result);
$low_stock_count = 0;
$items_data = [];
while($row = mysqli_fetch_assoc($result)) {
    if ($row['quantity'] <= $row['threshold']) $low_stock_count++;
    $items_data[] = $row;
}
?>

<style>
    .inventory-stats {
        display: flex;
        gap: 20px;
        margin-bottom: 25px;
    }
    .stat-box {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        flex: 1;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .low-stock-row {
        background: #fff5f5 !important;
        border-left: 4px solid #e74c3c;
    }
    .stock-bar-container {
        width: 120px;
        background: #eee;
        height: 8px;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 8px;
    }
    .stock-bar-fill {
        height: 100%;
        border-radius: 10px;
    }
    .inventory-card {
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        border: none;
        background: #fff;
    }
</style>

<div class="admin-wrapper">
    <div class="content-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: #2c3e50;">Inventory Management</h1>
            <p style="color: #7f8c8d;">Monitor stock levels and manage company assets.</p>
        </div>
        <?php if (has_permission('manage_inventory')): ?>
            <a href="manage.php" class="page-btn" style="background: #27ae60; padding: 12px 24px; border-radius: 8px; font-weight: 600; text-decoration: none; color: white;">
                + Add New Item
            </a>
        <?php endif; ?>
    </div>

    <div class="inventory-stats">
        <div class="stat-box">
            <div class="stat-icon" style="background: rgba(52, 152, 219, 0.1); color: #3498db;">📦</div>
            <div>
                <span style="display: block; font-size: 14px; color: #7f8c8d;">Total Items</span>
                <span style="font-size: 22px; font-weight: 700;"><?php echo $total_items; ?></span>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-icon" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;">⚠️</div>
            <div>
                <span style="display: block; font-size: 14px; color: #7f8c8d;">Low Stock Alert</span>
                <span style="font-size: 22px; font-weight: 700; color: #e74c3c;"><?php echo $low_stock_count; ?></span>
            </div>
        </div>
    </div>

    <div class="inventory-card">
        <table class="admin-table" style="width: 100%; border-collapse: collapse;">
            <thead style="background: #f8f9fa;">
                <tr>
                    <th style="padding: 18px; text-align: left; color: #34495e;">Item Name</th>
                    <th style="padding: 18px; text-align: left; color: #34495e;">Current Stock</th>
                    <th style="padding: 18px; text-align: left; color: #34495e;">Threshold</th>
                    <th style="padding: 18px; text-align: left; color: #34495e;">Status</th>
                    <?php if (has_permission('manage_inventory')): ?>
                        <th style="padding: 18px; text-align: right; color: #34495e;">Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items_data as $row): 
                    $is_low = ($row['quantity'] <= $row['threshold']);
                    // Visual bar logic
                    $percent = ($row['quantity'] > 0) ? min(($row['quantity'] / ($row['threshold'] * 2)) * 100, 100) : 0;
                    $bar_color = $is_low ? '#e74c3c' : '#2ecc71';
                ?>
                <tr class="<?php echo $is_low ? 'low-stock-row' : ''; ?>" style="border-bottom: 1px solid #eee;">
                    <td style="padding: 18px;">
                        <span style="display: block; font-weight: 700; color: #2c3e50;"><?php echo $row['item_name']; ?></span>
                        <small style="color: #95a5a6;">Ref ID: #<?php echo $row['id']; ?></small>
                    </td>
                    <td style="padding: 18px;">
                        <span style="font-weight: 600;"><?php echo $row['quantity']; ?> Units</span>
                        <div class="stock-bar-container">
                            <div class="stock-bar-fill" style="width: <?php echo $percent; ?>%; background: <?php echo $bar_color; ?>;"></div>
                        </div>
                    </td>
                    <td style="padding: 18px; color: #7f8c8d;"><?php echo $row['threshold']; ?></td>
                    <td style="padding: 18px;">
                        <?php if ($is_low): ?>
                            <span style="background: #e74c3c; color: white; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">LOW STOCK</span>
                        <?php else: ?>
                            <span style="background: #2ecc71; color: white; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">HEALTHY</span>
                        <?php endif; ?>
                    </td>
                    <?php if (has_permission('manage_inventory')): ?>
                    <td style="padding: 18px; text-align: right;">
                        <a href="manage.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: #3498db; font-weight: 600; margin-right: 15px;">Edit</a>
                        <a href="javascript:void(0);" 
                           style="text-decoration: none; color: #e74c3c; font-weight: 600;" 
                           onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo addslashes($row['item_name']); ?>')">
                           Delete
                        </a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// 1. Delete Confirmation Logic
function confirmDelete(id, name) {
    Swal.fire({
        title: 'Delete Item?',
        text: "Are you sure you want to remove " + name + " from inventory?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#95a5a6',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Keep it',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'delete.php?id=' + id;
        }
    })
}

// 2. Success/Error Toast Notifications
<?php if(isset($_GET['success'])): ?>
    Swal.fire({ icon: 'success', title: 'Saved!', text: 'Inventory updated successfully.', timer: 2500, showConfirmButton: false });
<?php endif; ?>

<?php if(isset($_GET['deleted'])): ?>
    Swal.fire({ icon: 'success', title: 'Removed!', text: 'Item has been deleted.', timer: 2500, showConfirmButton: false });
<?php endif; ?>
</script>

<?php include '../../includes/footer.php'; ?>