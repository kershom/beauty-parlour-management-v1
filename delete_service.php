<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION['role'] != 'admin') {
    header("Location: user_dashboard.php");
    exit();
}
include 'config.php';

$id = $_GET['id'];
$sql = "DELETE FROM services WHERE id='$id'";

if ($conn->query($sql)) {
    header("Location: manage_services.php");
} else {
    echo "Error: " . $conn->error;
}
?>