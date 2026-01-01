<?php 
// 1. DATABASE & LOGIC FIRST (100% PRESERVED)
require_once '../../config.php'; 
require_once '../../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

$tid = (int)$_GET['id'];

$current_task_res = mysqli_query($conn, "SELECT progress_pct FROM tasks WHERE id = $tid");
$current_task = mysqli_fetch_assoc($current_task_res);
$existing_progress = (int)$current_task['progress_pct'];

$override_check = mysqli_query($conn, "SELECT is_enabled FROM modules WHERE module_name = 'Admin Override'");
$override_data = mysqli_fetch_assoc($override_check);
$is_override_globally_on = ($override_data && $override_data['is_enabled'] == 1);

$can_override = (has_permission('manage_tasks') && $is_override_globally_on);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_update'])) {
    $new_progress = (int)$_POST['progress_pct'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $uid = $_SESSION['user_id'];

    if ($new_progress < $existing_progress && !$can_override) {
        $err = !$is_override_globally_on ? "override_disabled" : "backward";
        header("Location: details.php?id=$tid&error=$err");
        exit();
    } else {
        if ($new_progress < $existing_progress) { $comment = "[ADMIN OVERRIDE] " . $comment; }
        mysqli_query($conn, "INSERT INTO task_comments (task_id, user_id, comment, progress_update) 
                             VALUES ($tid, $uid, '$comment', $new_progress)");
        mysqli_query($conn, "UPDATE tasks SET progress_pct = $new_progress WHERE id = $tid");
        header("Location: details.php?id=$tid&success=1");
        exit();
    }
}

require_once '../../includes/header.php'; 
$task = mysqli_query($conn, "SELECT t.*, u.username FROM tasks t LEFT JOIN users u ON t.assigned_to = u.id WHERE t.id = $tid")->fetch_assoc();
?>

<style>
    .details-container { padding: 30px; background: #f4f7f6; min-height: 100vh; font-family: 'Inter', sans-serif; }
    
    /* Status Banners */
    .alert-banner { padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; font-weight: 600; display: flex; align-items: center; gap: 12px; animation: slideIn 0.3s ease-out; }
    .error-banner { background: #fff5f5; color: #c53030; border-left: 5px solid #fc8181; }
    .success-banner { background: #f0fff4; color: #2f855a; border-left: 5px solid #68d391; }

    /* Layout Cards */
    .control-panel { background: #fff; border-radius: 20px; padding: 35px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); border: none; }
    .timeline-panel { background: #fff; border-radius: 20px; padding: 35px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); border: none; }

    /* Modern Range Slider */
    .range-container { margin: 30px 0; background: #fdfdfd; padding: 25px; border-radius: 15px; border: 1px solid #eee; text-align: center; }
    input[type=range] { width: 100%; height: 6px; border-radius: 5px; background: #e2e8f0; outline: none; -webkit-appearance: none; cursor: pointer; }
    input[type=range]::-webkit-slider-thumb { -webkit-appearance: none; width: 22px; height: 22px; border-radius: 50%; background: #3498db; border: 4px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }

    /* Feed/Timeline Items */
    .update-item { padding: 20px; border-radius: 15px; margin-bottom: 15px; border: 1px solid #f1f1f1; transition: 0.2s; }
    .update-standard { border-left: 4px solid #3498db; background: #fff; }
    .update-override { border-left: 4px solid #e67e22; background: #fffaf0; }
    
    .progress-tag { display: inline-block; padding: 4px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; margin-top: 10px; text-transform: uppercase; }
    .tag-blue { background: #e1f0ff; color: #0056b3; }
    .tag-orange { background: #ffe8cc; color: #995500; }

    /* Override Badge */
    .override-active-pill { font-size: 10px; font-weight: 800; color: #e67e22; background: rgba(230, 126, 34, 0.1); padding: 5px 10px; border-radius: 6px; text-transform: uppercase; }

    @keyframes slideIn { from { transform: translateY(-10px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>

<div class="details-container">
    <?php if(isset($_GET['error'])): ?>
        <div class="alert-banner error-banner">
            <span>⚠️</span>
            <?php echo ($_GET['error'] == 'override_disabled') ? "Admin Override is globally disabled." : "Manual adjustment required: Backward progress is restricted."; ?>
        </div>
    <?php endif; ?>
    <?php if(isset($_GET['success'])): ?>
        <div class="alert-banner success-banner"><span>✅</span> Progress log updated successfully.</div>
    <?php endif; ?>

    <div class="dashboard-grid" style="grid-template-columns: 1fr 1.6fr; gap: 30px;">
        <div class="control-panel">
            <h1 style="font-size: 26px; font-weight: 800; color: #2d3748; margin-bottom: 5px;"><?php echo $task['task_title']; ?></h1>
            <p style="color: #718096; font-size: 15px;">Project: <span style="font-weight: 700; color: #3498db;"><?php echo $task['project_name']; ?></span></p>
            
            <form method="POST" style="margin-top:40px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                    <h3 style="font-size: 14px; font-weight: 700; color: #4a5568; margin: 0; text-transform: uppercase; letter-spacing: 1px;">Update Progress</h3>
                    <?php if($can_override): ?><span class="override-active-pill">Override Enabled</span><?php endif; ?>
                </div>
                
                <div class="range-container">
                    <input type="range" name="progress_pct" 
                           min="<?php echo ($can_override) ? '0' : $task['progress_pct']; ?>" 
                           max="100" 
                           value="<?php echo $task['progress_pct']; ?>" 
                           oninput="document.getElementById('pct-val').innerText = this.value" >
                    <div style="margin-top:20px;">
                        <span style="font-size: 42px; font-weight: 900; color: #2d3748;"><span id="pct-val"><?php echo $task['progress_pct']; ?></span>%</span>
                    </div>
                </div>
                
                <label style="display: block; font-size: 13px; font-weight: 700; color: #4a5568; margin-bottom: 10px;">Update Notes</label>
                <textarea name="comment" class="form-control" placeholder="What was accomplished in this update?" required style="min-height: 140px; border-radius: 12px; border: 2px solid #edf2f7; padding: 15px; font-size: 15px; min-width: 100%;"></textarea>
                
                <button type="submit" name="post_update" class="page-btn" style="width:100%; margin-top:25px; padding:18px; border-radius:12px; font-weight: 800; background: #2d3748; color: #fff; border: none; cursor: pointer;">
                    Sync Work Progress
                </button>
            </form>
        </div>
        
        <div class="timeline-panel">
            <h3 style="font-size: 18px; font-weight: 800; color: #2d3748; margin-bottom: 25px;">Activity Feed</h3>
            <div style="max-height: 650px; overflow-y: auto; padding-right: 15px;">
                <?php 
                $comments = mysqli_query($conn, "SELECT c.*, u.username FROM task_comments c JOIN users u ON c.user_id = u.id WHERE c.task_id = $tid ORDER BY c.created_at DESC");
                if(mysqli_num_rows($comments) == 0) echo "<div style='text-align:center; color:#a0aec0; padding:50px;'>No activity recorded yet.</div>";
                
                while($c = mysqli_fetch_assoc($comments)): 
                    $is_ovr = (strpos($c['comment'], '[ADMIN OVERRIDE]') !== false);
                    $clean_comment = str_replace('[ADMIN OVERRIDE]', '', $c['comment']);
                ?>
                    <div class="update-item <?php echo $is_ovr ? 'update-override' : 'update-standard'; ?>">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span style="color: #2d3748; font-weight: 700; font-size: 14px;"><?php echo $c['username']; ?></span>
                            <span style="color: #a0aec0; font-size: 12px; font-weight: 500;"><?php echo date('M d, H:i', strtotime($c['created_at'])); ?></span>
                        </div>
                        <p style="margin: 12px 0 0 0; font-size: 15px; color: #4a5568; line-height: 1.6;">
                            <?php if($is_ovr): ?><strong style="color:#e67e22;">[OVERRIDE]</strong> <?php endif; ?>
                            <?php echo htmlspecialchars($clean_comment); ?>
                        </p>
                        <div class="progress-tag <?php echo $is_ovr ? 'tag-orange' : 'tag-blue'; ?>">
                            Target: <?php echo $c['progress_update']; ?>%
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>