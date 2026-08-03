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
$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Additional Styles for Edit User Page */
        .email-display {
            font-size: 16px;
            color: #555;
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h1>Edit User</h1>
        <p class="email-display"><strong>Email:</strong> <?php echo $row['email']; ?></p>
        <form action="edit_user_process.php" method="POST">
            <input type="hidden" name="email" value="<?php echo $row['email']; ?>">
            <label for="role">Role</label>
            <select id="role" name="role" class="input-field" required>
                <option value="user" <?php echo ($row['role'] == 'user') ? 'selected' : ''; ?>>User</option>
                <option value="admin" <?php echo ($row['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
            </select>
            <button type="submit">Update User</button>
        </form>
        <a href="manage_users.php"><button>Back to Manage Users</button></a>
    </div>
</body>

</html>