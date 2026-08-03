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
    $service_name = $_POST['service_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $category_id = $_POST['category_id'];

    $stmt = $conn->prepare("INSERT INTO services (service_name, description, price, duration, category_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdii", $service_name, $description, $price, $duration, $category_id);

    if ($stmt->execute()) {
        header("Location: manage_services.php");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>