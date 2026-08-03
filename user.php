<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}
include 'config.php';

$email = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="login-container">
        <h1>User Profile</h1>
        <p>Email: <?php echo $row['email']; ?></p>
        <p>Role: <?php echo $row['role']; ?></p>
        <a href="edit_user.php?id=<?php echo $row['id']; ?>"><button>Edit Profile</button></a>
        <a href="user_dashboard.php"><button>Back to Dashboard</button></a>
    </div>
</body>

</html>