<?php
include 'header.php';
session_start();

// Check if OTP and email are set
if (!isset($_SESSION['otp']) || !isset($_SESSION['pending_email'])) {
    header("Location: login.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_otp = trim($_POST['otp']);

    if ($entered_otp == $_SESSION['otp']) {
        $_SESSION['user_id'] = $_SESSION['pending_user_id'];
        $_SESSION['username'] = $_SESSION['pending_username'];
        $_SESSION['email'] = $_SESSION['pending_email'];
        $_SESSION['profile_photo'] = $_SESSION['pending_profile_photo'];

        unset($_SESSION['otp'], $_SESSION['pending_user_id'], $_SESSION['pending_username'], $_SESSION['pending_email'], $_SESSION['pending_profile_photo']);

        header("Location: macshome.php");
        exit();
    } else {
        $error = "Invalid OTP! Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>
   <style>
    * {
        box-sizing: border-box;
    }

    html, body {
        height: 100%;
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #e9eff5;
    }

    .page-container {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .main-content {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px; /* Added for mobile padding */
    }

    .otp-box {
        background-color: #fff;
        padding: 40px 30px;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
        text-align: center;
    }

    .otp-box h2 {
        margin-bottom: 10px;
        font-size: 24px;
        color: #1e88e5;
    }

    .otp-box p {
        font-size: 14px;
        color: #555;
        margin-bottom: 20px;
    }

    .otp-box input[type="text"] {
        width: 100%;
        padding: 12px 15px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-bottom: 20px;
        transition: border-color 0.3s;
    }

    .otp-box input[type="text"]:focus {
        border-color: #1e88e5;
        outline: none;
    }

    .otp-box button {
        background-color: #1e88e5;
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .otp-box button:hover {
        background-color: #1565c0;
    }

    .error {
        margin-top: 15px;
        color: #d32f2f;
        font-size: 14px;
    }

    footer {
        background-color: #1e88e5;
        color: white;
        text-align: center;
        padding: 15px 0;
    }

    /* === Mobile Responsive Styles === */
    @media (max-width: 480px) {
        .otp-box {
            padding: 30px 20px;
        }

        .otp-box h2 {
            font-size: 20px;
        }

        .otp-box button {
            width: 100%;
            padding: 12px;
        }
    }
</style>

</head>
<body>
    <div class="page-container">
        <div class="main-content">
            <div class="otp-box">
                <h2>Verify OTP</h2>
                <p>A verification code has been sent to your email address.</p>
                <form method="POST">
                    <input type="text" name="otp" placeholder="Enter 6-digit OTP" maxlength="6" required>
                    <button type="submit">Verify</button>
                </form>
                <?php if (isset($error)) echo '<p class="error">' . $error . '</p>'; ?>
            </div>
        </div>

        <?php include 'footer.php'; ?>
    </div>
</body>
</html>
