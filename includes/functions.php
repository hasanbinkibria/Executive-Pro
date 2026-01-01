<?php
// Securely include config
require_once dirname(__DIR__) . '/config.php';

/**
 * Checks if current logged-in user has a specific permission
 */
function has_permission($perm_key) {
    global $conn;
    
    // 1. Session Check
    if (!isset($_SESSION['user_id'])) return false;
    
    $uid = (int)$_SESSION['user_id'];
    $rid = (int)$_SESSION['role_id'];

    // 2. SuperAdmin Master Bypass
    if ($rid === 1) return true;

    // 3. The Query
    // This query checks if the permission_key exists and is linked to the user 
    // EITHER via their role OR via their specific user_id override.
    $query = "SELECT p.id FROM permissions p
              LEFT JOIN role_permissions rp ON p.id = rp.permission_id AND rp.role_id = $rid
              LEFT JOIN user_permissions up ON p.id = up.permission_id AND up.user_id = $uid
              WHERE p.permission_key = '$perm_key' 
              AND (rp.role_id IS NOT NULL OR up.user_id IS NOT NULL)
              LIMIT 1";

    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return true;
    }

    return false;
}
/**
 * Simple function to log actions to the database
 */
function write_log($action) {
    global $conn;
    $user_id = $_SESSION['user_id'] ?? NULL;
    $ip = $_SERVER['REMOTE_ADDR'];

    $stmt = $conn->prepare("INSERT INTO logs (user_id, action_desc, ip_address) VALUES (?, ?, ?)");
    if($stmt) {
        $stmt->bind_param("iss", $user_id, $action, $ip);
        $stmt->execute();
    }
}
?>