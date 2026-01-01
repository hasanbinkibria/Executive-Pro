<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Credentials
$host     = "localhost";
$db_user  = "root";
$db_pass  = "";
$db_name  = "executivepro";

// Create Connection
$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

// Check Connection
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// System Constants
define('APP_NAME', 'ExecutivePro');
define('BASE_URL', 'http://localhost/ExecutivePro/');
?>