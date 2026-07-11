<?php
    session_start();
    include 'header.php';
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
            background:#fff;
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
            margin-top: 20px;
        }

        .extra-title {
            font-size: 28px;
            font-weight: bold;
            color: #1652F0;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .extra-image {
            width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 0;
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

        /* History Section */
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

        .history-slideshow {
            position: relative;
            width: 90%;
            height: 700px;
            margin: auto;
            overflow: hidden;
            border-radius: 10px;
        }

        .history-slide {
            position: absolute;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .history-slide.active {
            opacity: 1;
            z-index: 1;
        }

        .prev, .next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 30px;
            background-color: transparent;
            color:rgb(255, 255, 255);
            border: none;
            padding: 10px;
            cursor: pointer;
            z-index: 10;
            transition: all 0.3s ease;
        }

        .prev:hover, .next:hover {
            background-color: rgba(22, 82, 240, 0.1);
            border-radius: 50%;
        }

        .prev { left: 10px; }
        .next { right: 10px; }

        /* Base Styles */
.mission-vision-container {
    display: flex;
    background: #fff;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.mission-section {
    text-align: center;
    padding: 20px;
    max-width: 800px;
}

.section-title, .extra-title, .team-title, .history-title {
    color: #1652F0;
    text-transform: uppercase;
    font-weight: bold;
    margin-bottom: 20px;
}

.section-title { font-size: 30px; }
.extra-title { font-size: 28px; }
.team-title, .history-title { font-size: 32px; }

.highlight-text {
    font-size: 22px;
    font-weight: bold;
    color: #1652F0;
}

.extra-image-section {
    text-align: center;
    margin-top: 20px;
}

.extra-image {
    width: 100%;
    max-width: 1000px;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.team-section, .history-section {
    text-align: center;
    margin-top: 50px;
}

.team-image {
    max-width: 90%;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.history-slideshow {
    position: relative;
    width: 90%;
    max-width: 1000px;
    height: 700px;
    margin: auto;
    overflow: hidden;
    border-radius: 10px;
}

.history-slide {
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0;
    transition: opacity 1s ease-in-out;
}

.history-slide.active {
    opacity: 1;
    z-index: 1;
}

.prev, .next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    font-size: 30px;
    background-color: transparent;
    color: white;
    border: none;
    padding: 10px;
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s ease;
}

.prev:hover, .next:hover {
    background-color: rgba(22, 82, 240, 0.1);
    border-radius: 50%;
}

.prev { left: 10px; }
.next { right: 10px; }

/* Responsive Design */
@media (max-width: 768px) {
    .mission-vision-container {
        flex-direction: column;
        padding: 10px;
    }

    .mission-section {
        padding: 10px;
    }

    .section-title { font-size: 24px; }
    .highlight-text { font-size: 18px; }

    .extra-title, .team-title, .history-title {
        font-size: 24px;
    }

    .extra-image, .team-image {
        max-width: 100%;
    }

    .history-slideshow {
        height: 300px;
    }

    .prev, .next {
        font-size: 24px;
        padding: 6px;
    }
}

@media (max-width: 480px) {
    .highlight-text { font-size: 16px; }
    .mission-section p {
        font-size: 14px;
    }
}


    </style>
</head>
<body>

<!-- Extra Image Section (Mission/Vision Image) -->
<div class="extra-image-section">
    <img src="misv.jpg" alt="Mission and Vision" class="extra-image">
</div>

<!-- Mission and Vision Text Section -->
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
</div>

<!-- Our Team Section -->
<div class="team-section">
    <h2 class="team-title">Our Team</h2>
    <img src="doc.jpg" alt="Doctor's Images" class="team-image">
</div>

<!-- History Section -->
<div class="history-section">
    <h2 class="history-title">Our History</h2>
    <div class="history-slideshow">
        <img src="mach.jpg" alt="History Image 1" class="history-slide active">
        <img src="his1.jpg" alt="History Image 2" class="history-slide">
        <img src="his2.jpg" alt="History Image 3" class="history-slide">
    </div>
    <button class="prev" onclick="changeSlide(-1)">&#10094;</button>
    <button class="next" onclick="changeSlide(1)">&#10095;</button>
</div>

<?php include 'chat.php'; ?>
<?php include 'footer.php'; ?>

<script>
    let slideIndex = 0;
    const slides = document.querySelectorAll('.history-slide');

    function showSlides() {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === slideIndex);
        });
    }

    function changeSlide(n) {
        slideIndex = (slideIndex + n + slides.length) % slides.length;
        showSlides();
    }

    // Auto slide
    setInterval(() => changeSlide(1), 5000);

    // Show first slide initially
    showSlides();
</script>

</body>
</html>
