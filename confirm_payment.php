<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];

    // Fetch user's hashed password
    $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
    $stmt->bind_param("s", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        // Payment successful
        $service_id = $_SESSION['service_id'];
        $appointment_date = $_SESSION['appointment_date'];
        $appointment_time = $_SESSION['appointment_time'];
        $price = $_SESSION['price'];
        $payment_method = $_POST['payment_method']; // From enter_password.php
        $card_number = $_POST['card_number']; // From enter_password.php

        // Insert appointment
        $stmt = $conn->prepare("INSERT INTO appointments (user_email, service_id, appointment_date, appointment_time, price, payment_method, payment_details, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed')");
        $stmt->bind_param("sisssss", $_SESSION['user_id'], $service_id, $appointment_date, $appointment_time, $price, $payment_method, $card_number);
        if ($stmt->execute()) {
            // Redirect to success page
            header("Location: payment_success.php");
            exit();
        } else {
            // Database error
            header("Location: payment_failed.php?error=database_error");
            exit();
        }
    } else {
        // Invalid password
        header("Location: payment_failed.php?error=invalid_password");
        exit();
    }
}
?>