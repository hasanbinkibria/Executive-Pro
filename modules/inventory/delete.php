<?php
require_once '../../config.php';
require_once '../../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!has_permission('manage_inventory') || !isset($_GET['id'])) {
    die("Unauthorized");
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("DELETE FROM inventory WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    write_log("Deleted Inventory Item ID: $id");
}

header("Location: view.php");
exit();