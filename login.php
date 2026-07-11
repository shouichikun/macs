<?php
session_start();
include 'header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: macshome.php");
    exit();
}
$login_error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
$signup_success = $_SESSION['signup_success'] ?? '';
unset($_SESSION['signup_success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Macs Clinic</title>
    <link href="macs.jpg" rel="icon">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #eef2f3, #d9e2ec);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
        }

        .form-box {
            background: #ffffff;
            padding: 35px 30px;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 420px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .form-box h2 {
            color: #1a202c;
            font-size: 26px;
            margin-bottom: 20px;
        }

        .form-box input[type="email"],
        .form-box input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            margin: 10px 0 16px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-size: 15px;
            transition: border-color 0.2s;
        }

        .form-box input:focus {
            border-color: #3182ce;
            outline: none;
            box-shadow: 0 0 0 2px rgba(49, 130, 206, 0.2);
        }

        .form-box label {
            display: flex;
            align-items: center;
            font-size: 14px;
            color: #4a5568;
            margin-bottom: 15px;
            cursor: pointer;
        }

        .form-box input[type="checkbox"] {
            margin-right: 8px;
        }

        .form-box button {
            width: 100%;
            padding: 12px;
            background: #2b6cb0;
            color: white;
            font-size: 16px;
            font-weight: 500;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s ease;
        }

        .form-box button:hover {
            background: #2c5282;
        }

        .form-box p {
            font-size: 14px;
            margin-top: 18px;
        }

        .form-box a {
            color: #2b6cb0;
            text-decoration: none;
            font-weight: 500;
        }

        .form-box a:hover {
            text-decoration: underline;
        }

        .success,
        .error {
            padding: 12px 14px;
            margin-bottom: 15px;
            border-radius: 8px;
            font-size: 14px;
            text-align: left;
        }

        .success {
            background: #e6fffa;
            color: #2c7a7b;
            border: 1px solid #b2f5ea;
        }

        .error {
            background: #ffe0e0;
            color: #b30000;
            border: 1px solid #f5c2c2;
        }

        @media (max-width: 480px) {
            .form-box {
                padding: 25px 20px;
            }

            .form-box h2 {
                font-size: 22px;
            }

            .form-box p {
                font-size: 13px;
            }

            .form-box button {
                font-size: 15px;
            }
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Sign In</h2>

    <?php if ($signup_success): ?>
        <div class="success"><?= htmlspecialchars($signup_success) ?></div>
    <?php endif; ?>

    <?php if ($login_error): ?>
        <div class="error"><?= htmlspecialchars($login_error) ?></div>
    <?php endif; ?>

    <form method="post" action="auth.php">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <label><input type="checkbox"> Remember Me</label>
        <button type="submit" name="signin">Login</button>
    </form>

    <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
        <p>Log in As  <a href="index.php">Admin</a></p>

</div>

</body>
</html>