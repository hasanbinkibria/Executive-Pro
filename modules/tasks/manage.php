<?php 
ob_start();
date_default_timezone_set('Asia/Dhaka');
require_once '../../includes/header.php'; 

// 1. Permission Guard
if (!has_permission('manage_tasks')) { die("Access Denied"); }

// 2. Form Logic (PRESERVED)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_task'])) {
    $project = mysqli_real_escape_string($conn, $_POST['project_name']);
    $title = mysqli_real_escape_string($conn, $_POST['task_title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $assignee = (int)$_POST['assigned_to'];
    $priority = $_POST['priority'];
    $deadline = $_POST['deadline'];

    $sql = "INSERT INTO tasks (project_name, task_title, description, assigned_to, priority, deadline) 
            VALUES ('$project', '$title', '$desc', $assignee, '$priority', '$deadline')";

   if (mysqli_query($conn, $sql)) {
        // Log action for security audit
        if(function_exists('write_log')) {
            write_log("Deployed new task: $title for Project: $project");
        }
        
        header("Location: view.php?success=1");
        exit();
    }
}
?>

<style>
    .assignment-wrapper { padding: 40px; background: #f8fafd; min-height: 100vh; display: flex; justify-content: center; }
    .focus-card {
        background: #fff; width: 100%; max-width: 650px; padding: 40px;
        border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.08); border: none;
    }
    .form-section-title { font-size: 13px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; display: block; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
    
    .hq-label { display: block; margin-bottom: 8px; font-weight: 700; color: #334155; font-size: 14px; }
    .hq-input {
        width: 100%; padding: 12px 16px; border: 2px solid #edf2f7; border-radius: 10px;
        font-size: 15px; transition: 0.3s; box-sizing: border-box; margin-bottom: 20px;
    }
    .hq-input:focus { border-color: #3498db; outline: none; box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.1); }
    
    .dual-col { display: flex; gap: 20px; }
    .dual-col div { flex: 1; }

    .submit-btn {
        width: 100%; padding: 16px; background: #2ecc71; color: white; border: none;
        border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer;
        transition: 0.3s; margin-top: 10px; box-shadow: 0 4px 12px rgba(46, 204, 113, 0.2);
    }
    .submit-btn:hover { background: #27ae60; transform: translateY(-2px); box-shadow: 0 6px 15px rgba(46, 204, 113, 0.3); }
    
    .cancel-link { display: block; text-align: center; margin-top: 20px; color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 600; }
    .cancel-link:hover { color: #64748b; }
</style>

<div class="assignment-wrapper">
    <div class="focus-card">
        <div style="text-align: center; margin-bottom: 35px;">
            <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0;">Create New Task</h2>
            <p style="color: #64748b; margin-top: 8px;">Define objectives and delegate responsibilities.</p>
        </div>

        <form method="POST">
            <span class="form-section-title">Project Context</span>
            <div class="dual-col">
                <div>
                    <label class="hq-label">Project Name</label>
                    <input type="text" name="project_name" class="hq-input" placeholder="Finance Audit" required>
                </div>
                <div>
                    <label class="hq-label">Task Title</label>
                    <input type="text" name="task_title" class="hq-input" placeholder="Review Q3 Reports" required>
                </div>
            </div>

            <span class="form-section-title">Assignment & Schedule</span>
            <label class="hq-label">Assign To Employee</label>
            <select name="assigned_to" class="hq-input" required>
                <option value="">-- Choose Employee --</option>
                <?php 
                $users = mysqli_query($conn, "SELECT id, username FROM users ORDER BY username ASC");
                while($u = mysqli_fetch_assoc($users)) {
                    echo "<option value='".$u['id']."'>".$u['username']."</option>";
                }
                ?>
            </select>

            <div class="dual-col">
                <div>
                    <label class="hq-label">Priority Level</label>
                    <select name="priority" class="hq-input">
                        <option value="Low">Low</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="High">High</option>
                        <option value="Urgent">Urgent</option>
                    </select>
                </div>
                <div>
                    <label class="hq-label">Final Deadline</label>
                    <input type="date" name="deadline" class="hq-input" required min="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>

            <span class="form-section-title">Detailed Scope</span>
            <label class="hq-label">Description & Instructions</label>
            <textarea name="description" class="hq-input" rows="5" placeholder="Specify technical requirements or notes..."></textarea>

            <button type="submit" name="create_task" class="submit-btn">Deploy Task Assignment</button>
            <a href="view.php" class="cancel-link">Return to Tracker</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>