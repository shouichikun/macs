<?php 
echo "Auth file loaded<br>";
ob_start(); // Prevent headers from being sent prematurely
session_start();
include('dbconn.php'); 

// Show all errors while debugging (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// PHPMailer includes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'include/PHPMailer/PHPMailer.php';
require 'include/PHPMailer/SMTP.php';
require 'include/PHPMailer/Exception.php';

//////////////////////////////////////////
// ✅ SIGNUP HANDLER
//////////////////////////////////////////
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['signup'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['signup_error'] = "Invalid email format!";
        header("Location: login.php");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $con->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    if (!$stmt) {
        $_SESSION['signup_error'] = "Database error: " . $con->error;
        header("Location: login.php");
        exit();
    }

    $stmt->bind_param("sss", $username, $email, $hashedPassword);
    if ($stmt->execute()) {
        $_SESSION['signup_success'] = "Account created! You can now log in.";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['signup_error'] = "Email already registered or error occurred.";
        header("Location: login.php");
        exit();
    }
}

//////////////////////////////////////////
// ✅ LOGIN + OTP HANDLER
//////////////////////////////////////////
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['signin'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['login_error'] = "Invalid email format!";
        header("Location: login.php");
        exit();
    }

    $stmt = $con->prepare("SELECT id, username, password, profile_photo FROM users WHERE email = ?");
    if (!$stmt) {
        $_SESSION['login_error'] = "Database error: " . $con->error;
        header("Location: login.php");
        exit();
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $otp = rand(100000, 999999);
            $_SESSION['otp'] = $otp;
            $_SESSION['otp_expires'] = time() + 300;
            $_SESSION['pending_user_id'] = $row['id'];
            $_SESSION['pending_username'] = $row['username'];
            $_SESSION['pending_email'] = $email;
            $_SESSION['pending_profile_photo'] = $row['profile_photo'] ?? 'default.png';

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'macsmedicalclinic@gmail.com';
                $mail->Password = 'wljgxxarnzsernwb'; // ⚠️ Secure this using .env in production
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('macsmedicalclinic@gmail.com', 'Macs Clinic');
                $mail->addAddress($email, $row['username']);
                $mail->isHTML(true);
                $mail->Subject = 'Your OTP Code';
                $mail->Body = "<h3>Your OTP is: <strong>$otp</strong></h3>";

                $mail->send();

                header("Location: verify_otp.php");
                exit();
            } catch (Exception $e) {
                error_log("OTP email failed: " . $mail->ErrorInfo);
                $_SESSION['login_error'] = "OTP email failed: " . $mail->ErrorInfo;
                header("Location: login.php");
                exit();
            }

        } else {
            $_SESSION['login_error'] = "Incorrect password!";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Email is not registered!";
        header("Location: login.php");
        exit();
    }
}

ob_end_flush();
?>
