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
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $security_question_id = $_POST['security_question_id'];
    $security_answer = password_hash($_POST['security_answer'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (email, password, role, security_question_id, security_answer) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $email, $password, $role, $security_question_id, $security_answer);

    if ($stmt->execute()) {
        header("Location: manage_users.php");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>