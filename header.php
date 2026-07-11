<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mac's Medical Clinic</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="macs.jpg" rel="icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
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
            padding: 10px 20px;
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

        .nav-group {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .nav {
            display: flex;
            gap: 20px;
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

        .account-icon {
            font-size: 24px;
            color: #000;
            cursor: pointer;
        }

        .menu-toggle {
            display: none;
            font-size: 26px;
            cursor: pointer;
            color: #000;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-group {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 70px;
                right: 0;
                background: #fff;
                width: 100%;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                padding: 20px 0;
            }

            .nav-group.show {
                display: flex;
            }

            .nav {
                flex-direction: column;
                align-items: center;
                gap: 10px;
            }

            .account-icon {
                text-align: center;
                margin-top: 10px;
            }

            .menu-toggle {
                display: block;
            }
        }

        body {
            padding-top: 80px;
        }
    </style>
</head>
<body>

<div class="nav-container">
    <div class="logo-container">
        <a href="landing.php">
            <img src="macs.jpg" alt="Mac's Medical Clinic Logo">
        </a>
    </div>

    <div class="menu-toggle" onclick="toggleMenu()">
        <i class="fas fa-bars"></i>
    </div>

    <div class="nav-group" id="navGroup">
        <div class="nav">
            <a href="landing.php">Home</a>
            <a href="aboutus.php">About</a>
            <a href="uappointment.php">Book Appointment</a>
        </div>
        <div class="account-icon">
            <a href="login.php"><i class="fas fa-user-circle"></i></a>
        </div>
    </div>
</div>

<script>
    function toggleMenu() {
        const navGroup = document.getElementById('navGroup');
        navGroup.classList.toggle('show');
    }
</script>

</body>
</html>
