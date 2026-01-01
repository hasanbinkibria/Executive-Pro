<?php 
require_once '../../includes/header.php'; 

// 1. Permission Guard
if (!has_permission('approve_requisition')) {
    echo "<div class='admin-wrapper' style='display:flex; justify-content:center; align-items:center; min-height:60vh;'>";
    echo "<div class='card' style='border-top:5px solid #e74c3c; text-align:center; max-width: 500px; padding:40px;'>";
    echo "<h2 style='color:#c53030;'>🚫 Access Denied</h2>";
    echo "<p style='color:#718096; margin: 15px 0;'>You do not have the authorization to view requisition history.</p>";
    echo "<a href='../../dashboard.php' class='page-btn' style=' color:#fff  background:#2d3748; text-decoration:none;'>Return to Dashboard</a>";
    echo "</div></div>";
    include '../../includes/footer.php';
    exit();
}
?>

<style>
    .history-container { padding: 30px; background: #f8fafd; min-height: 100vh; }
    
    .history-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        padding: 25px;
        border: none;
    }

    .requester-info { display: flex; align-items: center; gap: 12px; }
    .avatar-sm {
        width: 35px; height: 35px; background: #edf2f7; 
        border-radius: 50%; display: flex; align-items: center; 
        justify-content: center; font-size: 13px; font-weight: 700; color: #4a5568;
        border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    /* Status Badges */
    .badge {
        padding: 6px 14px; border-radius: 20px; font-size: 11px; 
        font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .badge-approved { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .badge-rejected { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

    /* Item Presentation */
    .item-pill {
        background: #f1f5f9; color: #334155; padding: 5px 12px; 
        border-radius: 8px; font-size: 13px; font-weight: 600;
        display: inline-block; border: 1px solid #e2e8f0;
    }
    .qty-tag {
        color: #64748b; font-weight: 800; margin-left: 5px; font-size: 14px;
    }

    /* Typography */
    .processor-text { font-weight: 600; color: #334155; font-size: 14px; }
    .comment-text { font-size: 12px; color: #94a3b8; font-style: italic; margin-top: 4px; line-height: 1.4; }
</style>

<div class="history-container">
    <div class="content-header" style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: #1e293b; letter-spacing: -0.5px;">Requisition History</h1>
            <p style="color: #64748b;">A complete log of processed inventory requests and approvals.</p>
        </div>
        <?php if(has_permission('manage_requisition')): ?>
            <a href="manage.php" class="page-btn" style=" color: #fff; background: #2c3e50; text-decoration: none; padding: 12px 20px; border-radius: 10px;">
                ⚙️ Process Pending
            </a>
        <?php endif; ?>
    </div>

    <div class="history-card">
        <h3 style="margin-top: 0; padding-bottom: 15px; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 18px;">
            Archived Requisitions
        </h3>
        
        <div style="overflow-x: auto; margin-top: 10px;">
            <table class="admin-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; background: #f8fafc;">
                        <th style="padding: 18px; font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 700;">Employee</th>
                        <th style="padding: 18px; font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 700;">Requested Item</th>
                        <th style="padding: 18px; font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 700;">Final Status</th>
                        <th style="padding: 18px; font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 700;">Decision Log</th>
                        <th style="padding: 18px; font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 700;">Processed On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch only non-pending items (History)
                    $history_sql = "SELECT r.*, u1.username as requester, u2.username as processor, i.item_name 
                                    FROM requisitions r 
                                    JOIN users u1 ON r.user_id = u1.id 
                                    LEFT JOIN users u2 ON r.processed_by = u2.id 
                                    JOIN inventory i ON r.item_id = i.id 
                                    WHERE r.status != 'pending' 
                                    ORDER BY r.id DESC LIMIT 20";
                    $history = mysqli_query($conn, $history_sql);
                    
                    if(mysqli_num_rows($history) == 0): ?>
                        <tr><td colspan="5" style="text-align:center; padding:50px; color:#94a3b8;">No history records found.</td></tr>
                    <?php endif;

                    while($h = mysqli_fetch_assoc($history)):
                        $badge_class = 'badge-' . $h['status'];
                    ?>
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">
                        <td style="padding: 18px;">
                            <div class="requester-info">
                                <div class="avatar-sm"><?php echo strtoupper(substr($h['requester'], 0, 1)); ?></div>
                                <span style="font-weight: 700; color: #1e293b;"><?php echo $h['requester']; ?></span>
                            </div>
                        </td>
                        <td style="padding: 18px;">
                            <div class="item-pill"><?php echo $h['item_name']; ?></div>
                            <span class="qty-tag">×<?php echo $h['quantity']; ?></span>
                        </td>
                        <td style="padding: 18px;">
                            <span class="badge <?php echo $badge_class; ?>">
                                <?php echo strtoupper($h['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 18px;">
                            <div class="processor-text">
                                <span style="color:#94a3b8; font-weight:400;">By:</span> <?php echo $h['processor'] ?? 'System'; ?>
                            </div>
                            <div class="comment-text">
                                "<?php echo $h['admin_comment'] ?: 'No administrative feedback provided.'; ?>"
                            </div>
                        </td>
                        <td style="padding: 18px; color: #64748b; font-size: 13px; font-weight: 500;">
                            <?php echo date('M d, Y', strtotime($h['created_at'])); ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>