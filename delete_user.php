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

$email = $_GET['email'];
$sql = "DELETE FROM users WHERE email='$email'";

if ($conn->query($sql)) {
    header("Location: manage_users.php");
} else {
    echo "Error: " . $conn->error;
}
?>