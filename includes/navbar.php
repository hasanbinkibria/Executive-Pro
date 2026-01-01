<?php $root = "/ExecutivePro"; ?>
<style>
    /* Dropdown Styling */
    .dropdown-content {
        display: none;
        position: absolute;
        background-color: #ffffff;
        min-width: 180px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.1);
        z-index: 9999;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e1e4e8;
    }
    .dropdown-content a {
        color: #333;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
        font-size: 14px;
        transition: background 0.2s;
    }
    .dropdown-content a:hover { background-color: #f8f9fa; }
    .dropdown-content.show { display: block; }
    .dropdown { position: relative; display: inline-block; }
    .dropbtn { 
        cursor: pointer; 
        background: none; 
        border: none; 
        font-weight: 600;
        font-family: inherit;
    }
</style>

<nav class="top-nav">
    <div class="nav-container">
        <a href="<?php echo $root; ?>/dashboard.php" class="nav-logo">ExecutivePro</a>
        
        <ul class="nav-links">
            <li><a href="<?php echo $root; ?>/dashboard.php">📊 Dashboard</a></li>
            
            <?php if (has_permission('view_tasks')): ?>
                <li><a href="<?php echo $root; ?>/modules/ei_dashboard.php" style="color: #2ecc71;">📈 Intelligence</a></li>
            <?php endif; ?>

            <?php 
            // 1. Fetch enabled modules (excluding specialized ones)
            $nav_query = "SELECT * FROM modules WHERE is_enabled = 1 
                          AND module_name NOT IN ('Admin Override', 'Maintenance Mode', 'EI Dashboard')";
            $nav_result = mysqli_query($conn, $nav_query);

            while($m = mysqli_fetch_assoc($nav_result)):
                $slug = strtolower(str_replace(' ', '_', $m['module_name']));
                
                // 2. Determine if the dropdown should be visible
                $can_view_base = has_permission("view_" . $slug);
                $can_submit_req = ($m['module_name'] == 'Requisition' && has_permission('submit_requisition'));

                if ($can_view_base || $can_submit_req): 
            ?>
                <li class="dropdown">
                    <button type="button" class="dropbtn"><?php echo $m['module_name']; ?> ▾</button>
                    <div class="dropdown-content">
                        
                        <?php if ($m['module_name'] == 'Requisition'): ?>
                            <?php if (has_permission('approve_requisition')): ?>
                                <a href="<?php echo $root; ?>/modules/requisition/view.php">📋 View List</a>
                                <a href="<?php echo $root; ?>/modules/requisition/manage.php">⚙️ Management</a>
                            <?php endif; ?>

                            <?php if (has_permission('submit_requisition') || has_permission('view_requisition')): ?>
                                <a href="<?php echo $root; ?>/modules/requisition/submit.php">✍️ Submit Request</a>
                            <?php endif; ?>

                        <?php else: ?>
                            <a href="<?php echo $root; ?>/modules/<?php echo $slug; ?>/view.php">👁️ View List</a>
                            <?php if (has_permission("manage_" . $slug)): ?>
                                <a href="<?php echo $root; ?>/modules/<?php echo $slug; ?>/manage.php">🛠️ Management</a>
                            <?php endif; ?>
                        <?php endif; ?>

                    </div>
                </li>
            <?php 
                endif; 
            endwhile; 
            ?>

            <?php if ($_SESSION['role_id'] == 1): ?>
                <li class="dropdown">
                    <button type="button" class="dropbtn" style="color: #f1c40f;">⚙️ System ▾</button>
                    <div class="dropdown-content">
                        <a href="<?php echo $root; ?>/modules/manage_users.php">Users</a>
                        <a href="<?php echo $root; ?>/modules/manage_roles.php">Roles</a>
                        <a href="<?php echo $root; ?>/modules/manage_permissions.php">Matrix</a>
                        <a href="<?php echo $root; ?>/modules/manage_features.php" style="color:#e67e22; font-weight:bold;">Configurations</a>
                        <a href="<?php echo $root; ?>/modules/user_overrides.php">User Based Permission</a>
                    </div>
                </li>
            <?php endif; ?>
        </ul>

        <div class="nav-user">
            <span class="user-name">👤 <?php echo $_SESSION['username']; ?></span>
            <a href="<?php echo $root; ?>/logout.php" class="logout-pill">Logout</a>
        </div>
    </div>
</nav>

<script>
// Improved Dropdown JS
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('dropbtn')) {
        const menu = e.target.nextElementSibling;
        
        // Close all other menus
        document.querySelectorAll('.dropdown-content').forEach(m => {
            if(m !== menu) m.classList.remove('show');
        });

        // Toggle current menu
        menu.classList.toggle('show');
        e.stopPropagation();
    } else {
        // Close all menus when clicking outside
        document.querySelectorAll('.dropdown-content').forEach(m => m.classList.remove('show'));
    }
});
</script>