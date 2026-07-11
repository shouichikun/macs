<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in, and set the profile photo fallback
$profilePhoto = isset($_SESSION['profile_photo']) && file_exists($_SESSION['profile_photo'])
    ? $_SESSION['profile_photo']
    : 'default.png'; // Fallback image

// Fetch email and profile photo from the session or database if not set
if (isset($_SESSION['username']) && !isset($_SESSION['email'])) {
    include('dbconn.php');
    $stmt = $con->prepare("SELECT email, profile_photo FROM users WHERE username = ?");
    $stmt->bind_param("s", $_SESSION['username']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['email'] = $row['email'];
        $_SESSION['profile_photo'] = $row['profile_photo'] ?? 'default.png';
        $profilePhoto = $_SESSION['profile_photo'];  // Update the profile photo variable
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Mac's Medical Clinic</title>
    <link href="macs.jpg" rel="icon" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            padding: 10px 40px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .logo-container img {
            height: 50px;
        }

        /* Nav links container */
        .nav-group {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .nav a {
            text-decoration: none;
            color: #000;
            font-size: 16px;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav a:hover {
            color: #1e90ff;
        }

        /* Hamburger menu - hidden on desktop */
        .hamburger {
            display: none;
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
        }

        .account-icon {
            position: relative;
            cursor: pointer;
        }

        .account-icon img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            transition: transform 0.2s;
        }

        .account-icon:hover img {
            transform: scale(1.05);
        }

        .dropdown {
            position: absolute;
            top: 55px;
            right: 0;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            width: 250px;
            z-index: 1;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease-in-out, visibility 0s 0.3s;
        }

        .dropdown.show {
            opacity: 1;
            visibility: visible;
            transition: opacity 0.3s ease-in-out;
        }

        .dropdown a {
            display: block;
            padding: 12px;
            text-decoration: none;
            color: #333;
            transition: background-color 0.3s;
        }

        .dropdown a:hover {
            background-color: #f1f1f1;
        }

        .dropdown .user-icon {
            text-align: center;
            margin-top: 15px;
        }

        .dropdown .user-icon img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
        }

        .dropdown .user-info {
            text-align: center;
            font-weight: bold;
            margin: 10px 0;
        }

        .dropdown .user-info .email {
            font-size: 14px;
            color: #777;
        }

        /* Mobile Styles */
        @media (max-width: 768px) {
            .nav-container {
                padding: 10px 20px;
                flex-wrap: wrap;
                height: auto;
            }

            .logo-container img {
                height: 40px;
            }

            /* Hide nav links initially on mobile */
            .nav {
                display: none;
                flex-direction: column;
                width: 100%;
                background: white;
                box-shadow: 0 8px 16px rgba(0,0,0,0.1);
                position: absolute;
                top: 70px;
                left: 0;
                padding: 10px 0;
                border-radius: 0 0 8px 8px;
            }

            /* Show nav when active */
            .nav.active {
                display: flex;
            }

            .nav a {
                padding: 10px 20px;
                margin: 0;
                border-bottom: 1px solid #eee;
            }

            .nav a:last-child {
                border-bottom: none;
            }

            .nav-group {
                gap: 10px;
                align-items: center;
                width: auto;
            }

            /* Show hamburger on mobile */
            .hamburger {
                display: block;
                color: #000;
            }

            .account-icon {
                order: 2;
            }

            .dropdown {
                width: 90vw;
                right: 5vw;
                top: 120px;
            }
        }

        @media (max-width: 480px) {
            .nav a {
                font-size: 14px;
            }

            .account-icon img {
                width: 35px;
                height: 35px;
            }

            .dropdown .user-icon img {
                width: 50px;
                height: 50px;
            }

            .dropdown {
                top: 110px;
                width: 95vw;
                right: 2.5vw;
            }
        }
    </style>
</head>
<body>

<div class="nav-container">
    <div class="logo-container">
        <a href="macshome.php">
            <img src="macs.jpg" alt="Mac's Medical Clinic Logo" />
        </a>
    </div>

    <!-- Hamburger icon for mobile -->
    <button class="hamburger" aria-label="Toggle navigation" onclick="toggleMenu()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="nav-group">
        <nav class="nav" id="navMenu">
            <a href="macshome.php">Home</a>
            <a href="about.php">About</a>
            <a href="appointment.php">Book Appointment</a>
        </nav>

        <div class="account-icon" onclick="toggleDropdown(event)">
            <img src="<?php echo htmlspecialchars($profilePhoto); ?>" alt="User" />
        </div>

        <div id="dropdown" class="dropdown">
            <?php if (isset($_SESSION['username'])): ?>
                <div class="user-icon">
                    <img src="<?php echo htmlspecialchars($profilePhoto); ?>" alt="User Icon" />
                </div>
                <div class="user-info">
                    <div><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                    <div class="email"><?php echo htmlspecialchars($_SESSION['email']); ?></div>
                </div>
                <a href="settings.php">Settings</a>
                <a href="logout.php">Log Out</a>
            <?php else: ?>
                <a href="login.php">Sign In</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function toggleMenu() {
        const nav = document.getElementById('navMenu');
        nav.classList.toggle('active');
    }

    function toggleDropdown(event) {
        event.stopPropagation(); // Prevent window click listener from closing dropdown immediately
        const dropdown = document.getElementById('dropdown');
        dropdown.classList.toggle('show');
    }

    // Close dropdown or nav when clicking outside
    window.addEventListener('click', function (e) {
        const dropdown = document.getElementById('dropdown');
        const accountIcon = document.querySelector('.account-icon');
        const nav = document.getElementById('navMenu');
        const hamburger = document.querySelector('.hamburger');

        if (!accountIcon.contains(e.target)) {
            dropdown.classList.remove('show');
        }

        // On mobile, if click outside nav and hamburger, close menu
        if (window.innerWidth <= 768) {
            if (!nav.contains(e.target) && !hamburger.contains(e.target)) {
                nav.classList.remove('active');
            }
        }
    });
</script>

</body>
</html>
