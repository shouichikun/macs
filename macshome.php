<?php 
    session_start();
    include  'uheader.php';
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" as="style">


    <style>
         body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        /* Slideshow Styles */
        .slideshow-container {
            position: relative;
            width: 100%;
            height: 600px;
            overflow: hidden;
            margin-top: 140px;
        }

        .slide{
            width: 100%;
            height: 100%;
            position: absolute;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            object-fit: cover;
        }

        .slide.active{
            opacity: 1;
        }
        /* Second Slideshow */
        .slideshow-container {
    position: relative;
    width: 100%;
    height: 600px;
    overflow: hidden;
    margin-top: 10px !important; /* Remove gap */
    padding-top: 0px !important;
}

.slide2 {
    width: 100%;
    height: 100%;
    position: absolute;
    opacity: 0;
    transition: opacity 1s ease-in-out;
    object-fit: cover;
    margin-bottom: 10%;
}

.slide2.active {
    opacity: 1;
}


        /* Navigation Buttons */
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
        /* Services Section */
        .services-section {
    text-align: center;
    padding: 50px 20px;
    background-color: #fff;
    margin-bottom: 10px !important; /* Remove gap */
    padding-bottom:10px !important; /* Remove extra padding */
}

        .services-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            max-width: 1200px;
            margin: auto;
        }

        .service-item {
            text-align: center;
            width: 200px;
        }

        .service-item i {
            font-size: 50px;
            color: #000;
        }

        /* Footer */
        footer {
            background-color: #fdfdfd;
            color: black;
            text-align: center;
            padding: 15px 0;
            margin-top: 50px;
            font-size: 16px;
            width: 100%;
        }
 .facilities-title{
    text-align: center;
    color: #1652F0;
 }

 .facilities-gallery {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    margin: 40px auto;
    max-width: 1200px;
    padding: 0 20px;
}

.facility-gallery-image {
    width: 250px;
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.facility-gallery-image:hover {
    transform: scale(1.05);
}

.facilities-text {
    max-width: 800px;
    text-align: center;
    margin: 30px auto; /* Center the text */
    font-size: 18px;
    line-height: 1.6;
    color: #333;
}

.services-container p, 
.services-container i {
    color: #1652F0;
}

@media (max-width: 768px) {
    .slideshow-container {
        height: 300px;
    }

    .slide, .slide2 {
        height: 100%;
        object-fit: cover;
    }

    .services-container {
        flex-direction: column;
        align-items: center;
    }

    .service-item {
        width: 80%;
    }

    .facilities-gallery {
        flex-direction: column;
        align-items: center;
    }

    .facility-gallery-image {
        width: 90%;
        height: auto;
    }

    .facilities-text {
        padding: 0 10px;
        font-size: 16px;
    }

    .prev, .next {
        font-size: 24px;
        padding: 5px;
    }

    .logo-container img {
        width: 120px;
        height: auto;
    }
}

@media (max-width: 480px) {
    .slideshow-container {
        height: 220px;
    }

    .facilities-title,
    .services-section h2 {
        font-size: 20px;
    }

    .facilities-text {
        font-size: 15px;
    }

    .service-item i {
        font-size: 36px;
    }

    footer {
        font-size: 14px;
        padding: 10px;
    }
}
    </style>
</head>
<body>

<div class="header">
    <div class="logo-container">
        <img src="macs.jpg" alt="Mac's Medical Clinic Logo">
    </div>
</div>

<!-- First Slideshow -->
<div class="slideshow-container">
    <img class="slide active" src="about.jpg" alt="Medical Document">
    <img class="slide" src="sched.jpg" alt="Clinic Schedule">
    <img class="slide" src="health.jpg" alt="Health Checkup">

    <button class="prev" onclick="changeSlide1(-1)">&#10094;</button>
    <button class="next" onclick="changeSlide1(1)">&#10095;</button>
</div>
<h2 class="facilities-title">Our Clinic Facilities</h2>

<!-- Facilities Gallery -->
<div class="facilities-gallery">
    <img src="fac1.jpg" alt="Facility Image 1" class="facility-gallery-image">
    <img src="fac2.jpg" alt="Facility Image 2" class="facility-gallery-image">
    <img src="fac3.jpg" alt="Facility Image 3" class="facility-gallery-image">
    <img src="fac4.jpg" alt="Facility Image 4" class="facility-gallery-image">
</div>

<!-- Facilities Description (Now Below the Gallery) -->
<div class="facilities-text">
    <p>At <strong>Mac's Medical Clinic</strong>, we are dedicated to providing quality healthcare in a clean and comfortable environment.</p>
    <p><strong style="color: #1652F0;">1. Modern Treatment Rooms</strong> – Our rooms are equipped with up-to-date medical tools to ensure you receive the best care.</p>
    <p><strong style="color: #1652F0;">2. Advanced Diagnostic Equipment</strong> – We use reliable machines and technology to help diagnose and treat patients accurately.</p>
    <p><strong style="color: #1652F0;">3. Clean and Safe Environment</strong> – We follow strict hygiene practices to keep our clinic safe and sanitary for everyone.</p>
</div>

</div>

<!-- Services Section -->
<div class="services-section">  
    <h2 style="color: #1652F0;">Our Services</h2><br>
    <div class="services-container">
        <div class="service-item">
            <i class="fa-solid fa-eye"></i>
            <p>Eye Check Up</p>
        </div>

        <div class="service-item">
            <i class="fa-solid fa-stethoscope"></i>
            <p>Consult</p>
        </div>

        <div class="service-item">
            <i class="fa-solid fa-x-ray"></i>
            <p>X-Ray</p>
        </div>

        <div class="service-item">
            <i class="fa-solid fa-hospital-user"></i>
            <p>Ultrasound</p>
        </div>
        
        <div class="service-item">
            <i class="fas fa-flask"></i>
            <p>Laboratory</p>
        </div>
    </div>
</div>

<!-- Second Slideshow -->
<div class="slideshow-container">
    <img class="slide2 active" src="eyecheck.jpg" alt="Facility 1">
    <img class="slide2" src="ultras.jpg" alt="Facility 2">
    <img class="slide2" src="check.jpg" alt="Facility 3">
    <img class="slide2" src="xray.jpg" alt="Facility 4">
    <img class="slide2" src="servi.jpg" alt="Facility 5">


    <button class="prev" onclick="changeSlide2(-1)">&#10094;</button>
    <button class="next" onclick="changeSlide2(1)">&#10095;</button>
</div>

<?php include 'ufooter.php'; ?>
<?php include 'chat.php'; ?>


<script>
    function setupSlideshow(slideClass) {
        let slides = document.querySelectorAll(`.${slideClass}`);
        let slideIndex = 0;

        function showSlides() { 
            slides.forEach((slide, i) => {
                slide.classList.toggle("active", i === slideIndex);
            });
        }

        function changeSlide(n) {
            slideIndex = (slideIndex + n + slides.length) % slides.length;
            showSlides();
        }

        setInterval(() => changeSlide(1), 5000);
        showSlides();

        return changeSlide;
    }

    let changeSlide1 = setupSlideshow('slide');
    let changeSlide2 = setupSlideshow('slide2');
</script>

</body>
</html>
