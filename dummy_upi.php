<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Payment Method</title>
    <link rel="stylesheet" href="styles.css">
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

        /* Additional Styles for Payment Method Page */
        #paymentDetails {
            display: none;
            margin-top: 15px;
        }

        .payment-method-label {
            font-size: 16px;
            color: #555;
            margin-bottom: 10px;
        }

        .payment-method-select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 15px;
        }
    </style>
    <script>
        function showPaymentInput() {
            document.getElementById('paymentDetails').style.display = 'block';
        }
    </script>
</head>

<body>
    <div class="login-container">
        <h1>Select Payment Method</h1>
        <form action="enter_password.php" method="POST">
            <label for="payment_method" class="payment-method-label">Choose a payment method:</label>
            <select id="payment_method" name="payment_method" class="payment-method-select"
                onchange="showPaymentInput()" required>
                <option value="">Select</option>
                <option value="upi">UPI</option>
                <option value="debit_card">Debit Card</option>
                <option value="credit_card">Credit Card</option>
            </select>

            <div id="paymentDetails">
                <label for="card_number">Enter UPI ID or Card Number:</label>
                <input type="text" id="card_number" name="card_number" class="input-field" required>
            </div>
            <button type="submit">Proceed to Payment</button>
        </form>
    </div>
</body>

</html>