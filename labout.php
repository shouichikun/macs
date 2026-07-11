<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mac's Medical Clinic</title>
    <link href="macs.jpg" rel="icon">
    <link href="macs.jpg" rel="apple-touch-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #fdfdfd;
            padding: 15px;
            font-size: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo-container {
            padding-left: 20px;
        }
        .logo-container img {
            height: 70px;
        }
        .nav {
            display: flex;
            gap: 50px;  
            padding-right: 20px;
        }
        .nav a {
            text-decoration: none;
            color: #000;
            font-size: 18px;
            padding: 10px 20px;
            cursor: pointer;
        }
        .nav a:hover {
            text-decoration: underline;
            background-color: rgb(233, 48, 48);
        }
        .dropdown {
            position: relative;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 5px;
            z-index: 1;
            min-width: 150px;
        }
        .dropdown:hover .dropdown-content {
            display: block;
        }
        .dropdown-content a {
            display: block;
            padding: 10px;
            color: black;
            text-decoration: none;
        }
        .dropdown-content a:hover {
            background-color: rgb(233, 48, 48);
        }
        .signup-button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 18px;
            cursor: pointer;
        }
        .signup-button:hover {
            background-color: #5197e0;
        }
        .intro-container {
            padding: 50px 20px;
            max-width: 1000px;
            margin: 50px auto;
        }
        .vision-mission-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 50px auto;
            max-width: 1000px;
        }
        .vision-box, .mission-box {
            background-color: #6fc3eb;
            color: black;
            padding: 40px;
            flex: 1;
            min-width: 300px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .values-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
        }
        .values-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        .value-box {
            padding: 20px;
            text-align: center;
            width: 150px;
        }
        .value-box i {
            font-size: 40px;
            color: #007bff;
        }
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: center;
            }
            .nav {
                flex-direction: column;
                gap: 10px;
            }
            .vision-mission-container {
                flex-direction: column;
            }
            .values-grid {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-container">
            <img alt="Medical Clinic Mac's Healthcare Logo" src="macs.jpg"/>
        </div>
        <div class="nav">
            <a href="landing.php">Home</a>
            <a href="labout.php">About Us</a>
            <div class="dropdown">
                <a href="#services">Services</a>
                <div class="dropdown-content">
                    <a href="#Eyechekup">Eye Check Up</a>
                    <a href="#ultrasound">Ultrasound</a>
                    <a href="#checkup">Check Up</a>
                    <a href="#xray">X-Ray</a>
                </div>
            </div>
            <a href="login.php">Book Appointment</a>
            <a href="lcontact.php">Contact Us</a>
            <a href="login.php" class="signup-button">Sign Up</a>
        </div>
    </div>
    <div class="intro-container">
        <h2> At Mac's Medical Clinic, we believe everyone should have access to quality and affordable healthcare services.</h2>
    </div>
    <div class="vision-mission-container">
        <div class="vision-box">
            <h2>Our Vision</h2>
            <p>To promote compassion and excellence in clinical practice. <br>  
            Mac's Medical Clinic envisions being a platform in helping the community maintain a healthy environment, <br>
            enabling people to access affordable healthcare services.</p>
        </div>
        <div class="mission-box">
            <h2>Our Mission</h2>
            <p>To provide quality, cost-effective healthcare and to build a legacy of compassionate care throughout our community.</p>
        </div>
    </div>
    <div class="values-container">
        <h2>At Mac's Medical Clinic, we live by these values</h2>
        <p>Empowering the community with value-added healthcare services.</p>
        <div class="values-grid">
            <div class="value-box">
                <i class="fas fa-hand-holding-heart"></i>
                <p>Compassion</p>
            </div>
            <div class="value-box">
                <i class="fas fa-money-bill"></i>
                <p>Affordable</p>
            </div>
            <div class="value-box">
                <i class="fas fa-sync-alt"></i>
                <p>Consistency</p>
            </div>
            <div class="value-box">
                <i class="fas fa-hand-pointer"></i>
                <p>Accessibility</p>
            </div>
        </div>
    </div>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Mac's Hospital. All Rights Reserved.</p>
    </footer>
</body>
</html>
