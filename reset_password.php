<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $security_question_id = $row['security_question_id'];
        $stmt = $conn->prepare("SELECT * FROM security_questions WHERE id = ?");
        $stmt->bind_param("i", $security_question_id);
        $stmt->execute();
        $question_result = $stmt->get_result();
        $question_row = $question_result->fetch_assoc();
        ?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Reset Password</title>
            <style>
                /* Import Google Font */
                @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

                /* Global Styles */
                body {
                    font-family: 'Poppins', sans-serif;
                    background-color: #f9f9f9;
                    color: #333;
                    margin: 0;
                    padding: 0;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    background-image: url('beauty.jpg');
                    /* Add a beauty-themed background image */
                    background-size: cover;
                    background-position: center;
                }

                .login-container {
                    background: rgba(255, 255, 255, 0.9);
                    padding: 30px;
                    border-radius: 15px;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                    width: 100%;
                    max-width: 400px;
                    text-align: center;
                    animation: fadeIn 1s ease-in-out;
                }

                h1 {
                    font-size: 24px;
                    color: #ff6f61;
                    /* Coral color for headings */
                    margin-bottom: 20px;
                }

                .input-field {
                    width: 100%;
                    padding: 12px;
                    margin: 10px 0;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    font-size: 14px;
                    transition: border-color 0.3s ease;
                }

                .input-field:focus {
                    border-color: #ff6f61;
                    outline: none;
                }

                button {
                    width: 100%;
                    padding: 12px;
                    border: none;
                    border-radius: 8px;
                    background: linear-gradient(45deg, #ff6f61, #ff9a8b);
                    /* Gradient button */
                    color: white;
                    font-size: 16px;
                    cursor: pointer;
                    transition: background 0.3s ease;
                }

                button:hover {
                    background: linear-gradient(45deg, #ff9a8b, #ff6f61);
                }

                .toggle-password {
                    cursor: pointer;
                    position: absolute;
                    right: 15px;
                    top: 50%;
                    transform: translateY(-50%);
                    color: #888;
                }

                .password-wrapper {
                    position: relative;
                }

                /* Animations */
                @keyframes fadeIn {
                    from {
                        opacity: 0;
                        transform: translateY(-20px);
                    }

                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            </style>
        </head>

        <body>
            <div class="login-container">
                <h1>Reset Password</h1>
                <p><strong>Security Question:</strong> <?php echo $question_row['question']; ?></p>
                <form action="update_password.php" method="POST">
                    <input type="hidden" name="email" value="<?php echo $email; ?>">
                    <label for="security_answer">Security Answer</label>
                    <input type="text" id="security_answer" name="security_answer" class="input-field" required>
                    <label for="new_password">New Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="new_password" name="new_password" class="input-field" required>
                        <span class="toggle-password" onclick="togglePassword()">👁️</span>
                    </div>
                    <button type="submit">Reset Password</button>
                </form>
            </div>
            <script>
                function togglePassword() {
                    var passwordField = document.getElementById("new_password");
                    passwordField.type = (passwordField.type === "password") ? "text" : "password";
                }
            </script>
        </body>

        </html>
        <?php
    } else {
        echo "Email not found.";
    }
}
?>