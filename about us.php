<?php
    session_start();
    include 'uheader.php';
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
        /* Mission & Vision Section */
        .mission-vision-container {
    display: flex;
    background:rgb(255, 255, 255); /* Light gray background for better visibility */
    border-radius: 10px; /* Rounded corners */
    border: 2px  black; /* Black border */
  
    justify-content: center;
    align-items: center;
    padding: 20px;

}

        .mission-section {
            text-align: center;
            padding: 20px;
            max-width: 800px;
        }

        .section-title {
            font-size: 30px;
            font-weight: bold;
            color: #1652F0;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .highlight-text {
            font-size: 22px;
            font-weight: bold;
            color: #1652F0;
}
        

        /* Extra Image Section */
        .extra-image-section {
            text-align: center;
            margin-top: 40px;
        }

        .extra-title {
            font-size: 28px;
            font-weight: bold;
            color: #1652F0;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .extra-image {
            max-width: 70%;
            margin-top: 10%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Our Team Section */
        .team-section {
            text-align: center;
            margin-top: 50px;
        }

        .team-title {
            font-size: 32px;
            font-weight: bold;
            color: #1652F0;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .team-image {
            max-width: 70%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .history-section {
        text-align: center;
        margin-top: 50px;
    }

    .history-title {
        font-size: 32px;
        font-weight: bold;
        color: #1652F0;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .history-image {
        max-width: 70%;
        height: auto;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    </style>
</head>
<body>


<!-- Extra Image Section -->
<div class="extra-image-section">
    <h2 class="extra-title"></h2>
    <img src="misv.jpg" alt="Facility Image" class="extra-image">
</div>

<!-- Mission and Vision Section -->
<div class="mission-vision-container">
    <div class="mission-section">
        <p class="highlight-text">
            Mac's Medical Clinic believes that everyone should be able to take care of their health and wellness.
        </p>
        <p>
            As a multi-specialty and full-service clinic, we empower people by making quality healthcare services and affordable healthcare to the public.
        </p>
        <p>
            Since its establishment, Mac's Medical Clinic has continued to serve as a trusted healthcare provider, ensuring that individuals receive timely and efficient medical care.
        </p>
    </div>
</div


<!-- Our Team Section -->
<div class="team-section">
    <h2 class="team-title">Our Team</h2>
    <img src="doctors.jpg" alt="Our Team - Image 1" class="team-image">
</div>

<div class="history-section">
    <h2 class="history-title">Our History</h2>
    <img src="mach.jpg" alt="Our History" class="history-image">
</div>

<?php include 'ufooter.php'; ?>

</body>
</html>
