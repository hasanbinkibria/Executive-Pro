<?php 
require_once '../../includes/header.php'; 

// 1. Permission Guard
if (!has_permission('view_tasks')) { die("Access Denied"); }

$uid = $_SESSION['user_id'];
$filter_query = "";

// Filter for "My Tasks" logic (PRESERVED)
if (isset($_GET['filter']) && $_GET['filter'] == 'mine') {
    $filter_query = " WHERE t.assigned_to = $uid";
}
?>

<style>
    .project-container { padding: 30px; background: #f8fafd; min-height: 100vh; font-family: 'Inter', sans-serif; }
    
    /* Header & Filter Styling */
    .tracker-header { margin-bottom: 35px; }
    .filter-pill-container { display: flex; gap: 10px; margin-top: 15px; }
    .filter-pill {
        padding: 8px 18px; border-radius: 25px; font-size: 13px; font-weight: 600;
        text-decoration: none; transition: 0.3s; background: #fff; border: 1px solid #e2e8f0; color: #64748b;
    }
    .filter-pill.active { background: #3498db; color: #fff; border-color: #3498db; box-shadow: 0 4px 12px rgba(52, 152, 219, 0.2); }

    /* Task Card Grid */
    .task-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 25px;
    }

    .task-card {
        background: #fff; border-radius: 16px; padding: 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9; position: relative;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .task-card:hover { transform: translateY(-5px); box-shadow: 0 12px 25px rgba(0,0,0,0.08); }

    /* Priority Badges */
    .priority-indicator {
        font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px; text-transform: uppercase;
    }
    .p-urgent { background: #fff5f5; color: #e74c3c; }
    .p-high { background: #fffaf0; color: #e67e22; }
    .p-normal { background: #ebf8ff; color: #3498db; }

    /* Progress Bar */
    .progress-track { width: 100%; height: 8px; background: #f1f5f9; border-radius: 10px; overflow: hidden; }
    .progress-fill { height: 100%; border-radius: 10px; transition: width 0.5s ease-in-out; }

    /* Metadata Icons */
    .meta-item { display: flex; align-items: center; gap: 6px; font-size: 13px; color: #64748b; font-weight: 500; }
    .btn-details {
        width: 100%; margin-top: 20px; padding: 12px; border-radius: 10px;
        background: #f8fafd; border: 1px solid #e2e8f0; color: #34495e;
        text-align: center; display: block; text-decoration: none; font-weight: 700;
        font-size: 13px; transition: 0.2s;
    }
    .btn-details:hover { background: #3498db; color: #fff; border-color: #3498db; }
</style>

<div class="project-container">
    <div class="tracker-header" style="display:flex; justify-content:space-between; align-items:flex-end;">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; color: #1e293b; margin:0;">Project Tracker</h1>
            <div class="filter-pill-container">
                <a href="view.php" class="filter-pill <?php echo !isset($_GET['filter']) ? 'active' : ''; ?>">All Projects</a>
                <a href="view.php?filter=mine" class="filter-pill <?php echo (isset($_GET['filter']) && $_GET['filter'] == 'mine') ? 'active' : ''; ?>">My Tasks</a>
            </div>
        </div>
        <?php if(has_permission('manage_tasks')): ?>
            <a href="manage.php" class="page-btn" style="background: #27ae60; border-radius: 8px; padding: 12px 24px;">+ New Task</a>
        <?php endif; ?>
    </div>

    <div class="task-grid">
        <?php 
        $sql = "SELECT t.*, u.username FROM tasks t LEFT JOIN users u ON t.assigned_to = u.id $filter_query ORDER BY t.deadline ASC";
        $res = mysqli_query($conn, $sql);

        while($t = mysqli_fetch_assoc($res)):
            // Dynamic styling based on priority
            $p_label = $t['priority'];
            $p_class = ($p_label == 'Urgent' ? 'p-urgent' : ($p_label == 'High' ? 'p-high' : 'p-normal'));
            $border_color = ($p_label == 'Urgent' ? '#e74c3c' : ($p_label == 'High' ? '#e67e22' : '#3498db'));
        ?>
        <div class="task-card" style="border-top: 5px solid <?php echo $border_color; ?>;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <span style="font-size:11px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:1px;"><?php echo $t['project_name']; ?></span>
                <span class="priority-indicator <?php echo $p_class; ?>"><?php echo $p_label; ?></span>
            </div>
            
            <h3 style="margin:0 0 10px 0; font-size:18px; color:#1e293b; line-height:1.4;"><?php echo $t['task_title']; ?></h3>
            
            <div style="margin:20px 0;">
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:12px; margin-bottom:8px;">
                    <span style="color:#64748b; font-weight:600;">Completion Progress</span>
                    <span style="color:#1e293b; font-weight:800;"><?php echo $t['progress_pct']; ?>%</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" style="width:<?php echo $t['progress_pct']; ?>%; background:<?php echo ($t['progress_pct'] == 100 ? '#2ecc71' : '#3498db'); ?>;"></div>
                </div>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid #f1f5f9; padding-top:15px; margin-top:20px;">
                <div class="meta-item">
                    <span style="font-size:16px;">👤</span>
                    <span><?php echo $t['username'] ?? 'Unassigned'; ?></span>
                </div>
                <div class="meta-item">
                    <span style="font-size:16px;">📅</span>
                    <span style="<?php echo (strtotime($t['deadline']) < time() && $t['progress_pct'] < 100) ? 'color:#e74c3c; font-weight:bold;' : ''; ?>">
                        <?php echo date('M d, Y', strtotime($t['deadline'])); ?>
                    </span>
                </div>
            </div>

            <a href="details.php?id=<?php echo $t['id']; ?>" class="btn-details">Updates & Feedback</a>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>