<?php
session_start();
// Log the logout before destroying the session
require_once 'config.php';
require_once 'includes/functions.php';

if (isset($_SESSION['user_id'])) {
    write_log("User logged out");
}

session_unset();
session_destroy();
header("Location: index.php");
exit();