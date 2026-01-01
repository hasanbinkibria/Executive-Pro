<?php
/**
 * ATTENDANCE MASTER PROCESSOR
 * Handles: Multi-In/Out, Dhaka Timezone Sync, Late Detection, Security
 */

// 1. FORCE DHAKA TIMEZONE IN PHP
date_default_timezone_set('Asia/Dhaka');
header('Content-Type: application/json');

// Catch any hidden errors to prevent "Stuck at Validating"
error_reporting(E_ALL);
ini_set('display_errors', 0);

try {
    require_once '../../config.php';

    if (!$conn) {
        throw new Exception("Database connection failed.");
    }

    // 2. FORCE MYSQL SESSION TO DHAKA (Fixes the 6 AM issue)
    mysqli_query($conn, "SET time_zone = '+06:00'");

    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    // 3. INPUT ACQUISITION
    $scanned_token = isset($_POST['token']) ? mysqli_real_escape_string($conn, $_POST['token']) : '';
    $device_id     = isset($_POST['device_id']) ? mysqli_real_escape_string($conn, $_POST['device_id']) : '';
    $user_id       = (int)($_SESSION['user_id'] ?? 0);
    $today         = date('Y-m-d');
    $current_time  = date('H:i:s'); // PHP-generated Dhaka time

    if ($user_id === 0) {
        throw new Exception("Session expired. Please log in again.");
    }

    // 4. FETCH SETTINGS
    $settings_query = mysqli_query($conn, "SELECT * FROM attendance_settings");
    $settings = [];
    while($row = mysqli_fetch_assoc($settings_query)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }

    $shift_start = $settings['shift_start'] ?? '09:00:00';
    $grace       = $settings['grace_period'] ?? '00:15:00';

    // 5. DETERMINE LOG TYPE (Flexible In/Out)
    $last_log_res = mysqli_query($conn, "SELECT log_type FROM attendance WHERE user_id = $user_id AND date = '$today' ORDER BY id DESC LIMIT 1");
    $last_log = mysqli_fetch_assoc($last_log_res);

    // Toggle: if no logs today or last was 'out' -> Next is 'in'
    $next_type = (!$last_log || $last_log['log_type'] == 'out') ? 'in' : 'out';

    // 6. CALCULATE STATUS
    $status = 'Present';
    if ($next_type == 'in') {
        // Only check "Late" for the first check-in of the day
        $in_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM attendance WHERE user_id = $user_id AND date = '$today' AND log_type = 'in'"));
        
        if ($in_count === 0) {
            $grace_parts = explode(':', $grace);
            $grace_mins  = ($grace_parts[0] * 60) + $grace_parts[1];
            
            $latest_allowed = strtotime("$shift_start + $grace_mins minutes");
            $actual_time    = strtotime($current_time);
            
            if ($actual_time > $latest_allowed) {
                $status = 'Late';
            }
        } else {
            $status = 'Returning';
        }
    }

    // 7. FINAL INSERT (Using PHP variables for time to ensure accuracy)
    $sql = "INSERT INTO attendance (user_id, date, time, log_type, status, device_used) 
            VALUES ($user_id, '$today', '$current_time', '$next_type', '$status', '$device_id')";
    
    if (!mysqli_query($conn, $sql)) {
        throw new Exception("DB Error: " . mysqli_error($conn));
    }

    $msg = ($next_type == 'in') ? "Checked In ($status)" : "Checked Out";
    
    echo json_encode([
        'status'  => 'success', 
        'message' => "$msg at " . date('h:i A', strtotime($current_time))
    ]);

} catch (Exception $e) {
    echo json_encode([
        'status'  => 'error', 
        'message' => $e->getMessage()
    ]);
}