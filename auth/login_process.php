<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Absolute path to connection
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

if (isset($_POST['login'])) {
    // 1. Sanitize and Trim
    $email = trim($_POST['email']); 
    $password = $_POST['password'];

    // 2. Prepared Statement for Security
    $sql = "SELECT u.*, r.role_name FROM users u 
            JOIN roles r ON u.role_id = r.id 
            WHERE u.email = ? LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // 3. SECURE BCRYPT VERIFICATION
        if (password_verify($password, $user['password'])) {
            
            // 4. Session Assignment
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role_id']   = $user['role_id'];
            $_SESSION['role_name'] = $user['role_name'];

            // 5. Audit Logging
            write_log("User logged in successfully: " . $user['username']);

            header("Location: ../dashboard.php");
            exit();
        } else {
            // Password mismatch
            header("Location: ../index.php?error=invalid_credentials");
            exit();
        }
    } else {
        // User not found
        header("Location: ../index.php?error=invalid_credentials");
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}