<?php
// 1. Start session and include core files
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

// 2. Security: Redirect to login if not authenticated
// (Allows access to index.php without being logged in)
if (!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) != 'index.php') {
    header("Location: /ExecutivePro/index.php");
    exit();
}

// 3. Global Module Guard: Block access if a module is disabled in System Control
$current_url = $_SERVER['PHP_SELF'];
if (strpos($current_url, 'modules/') !== false) {
    // Determine which module folder we are in
    $parts = explode('/', $current_url);
    $module_key = array_search('modules', $parts);
    $folder_name = $parts[$module_key + 1];

    // Check database status for this module
    // We normalize the folder name to match the module_name (removing spaces)
    $stmt = $conn->prepare("SELECT is_enabled FROM modules WHERE LOWER(REPLACE(module_name, ' ', '')) = ? LIMIT 1");
    $stmt->bind_param("s", $folder_name);
    $stmt->execute();
    $mod_res = $stmt->get_result()->fetch_assoc();

    // If module is found and is disabled (0), kill the process
    if ($mod_res && $mod_res['is_enabled'] == 0) {
        die("<div style='text-align:center; margin-top:100px; font-family:sans-serif;'>
                <h1 style='color:#e74c3c;'>Module Offline</h1>
                <p>This feature has been disabled by the System Administrator.</p>
                <a href='/ExecutivePro/dashboard.php' style='color:#3498db; text-decoration:none;'>← Back to Dashboard</a>
             </div>");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExecutivePro | Management System</title>
    
    <link rel="stylesheet" href="/ExecutivePro/assets/css/style.css?v=<?php echo time(); ?>">
    
    <style>
        /* Base reset to prevent sidebar layout bleeding through */
        body { margin: 0; padding: 0; display: block !important; }
        .main-content { margin-left: 0 !important; width: 100% !important; padding: 40px; box-sizing: border-box; }
    </style>
</head>
<body>

<?php 
// 4. Include Top Navigation if logged in
if(isset($_SESSION['user_id'])): 
    include 'navbar.php'; 
endif; 
?>

<div class="main-content">