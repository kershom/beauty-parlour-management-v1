<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user'; // Default role for new users
    $security_question_id = $_POST['security_question_id'];
    $security_answer = password_hash($_POST['security_answer'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (email, password, role, security_question_id, security_answer) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $email, $password, $role, $security_question_id, $security_answer);

    if ($stmt->execute()) {
        header("Location: login.php");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>