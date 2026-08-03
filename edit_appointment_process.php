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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE appointments SET appointment_date=?, appointment_time=?, status=? WHERE id=?");
    $stmt->bind_param("sssi", $appointment_date, $appointment_time, $status, $id);

    if ($stmt->execute()) {
        header("Location: manage_appointments.php");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>