<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mac's Medical Clinic</title>
    <link href="macs.jpg" rel="icon" />
    <link href="macs.jpg" rel="apple-touch-icon" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />

    <style>
        /* Enhanced Footer Section */
        .footer {
            background: linear-gradient(to right, #001f3f, #003366);
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 30px;
            font-family: 'Arial', sans-serif;
        }

        .footer-container {
            max-width: 1200px;
            margin: auto;
            padding: 0 20px;
        }

        .footer p, .footer a {
            margin: 5px 0;
        }

        .footer a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease-in-out;
        }

        .footer a:hover {
            color: #00bfff;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 15px 0;
        }

        .footer-links li {
            display: inline;
        }

        .social-icons {
            margin-top: 15px;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .social-icons a {
            color: white;
            font-size: 18px;
            transition: transform 0.3s ease-in-out;
        }

        .social-icons a:hover {
            transform: scale(1.2);
            color: #00bfff;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 500px;
            font-family: 'Arial', sans-serif;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            animation: fadeIn 0.3s ease-in-out;
            box-sizing: border-box;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: #000;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Centering the h2 in the modal */
        .modal-content h2 {
            text-align: center; /* Center the heading */
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .footer-container {
                padding: 0 15px;
            }

            .footer-links {
                flex-direction: column;
                gap: 10px;
                margin: 10px 0;
            }

            .footer-links li {
                display: block;
            }

            .social-icons {
                gap: 15px;
            }

            .social-icons a {
                font-size: 16px;
            }

            .modal-content {
                width: 90%;
                margin: 20% auto;
                padding: 15px;
            }
        }

        @media (max-width: 400px) {
            .footer-container {
                padding: 0 10px;
            }

            .footer p, .footer a {
                font-size: 14px;
            }

            .social-icons a {
                font-size: 14px;
            }

            .modal-content {
                width: 95%;
                margin: 25% auto;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<!-- Enhanced Footer Section -->
<footer class="footer">
    <div class="footer-container">
        <p>&copy; 2025 Mac's Medical Clinic. All rights reserved.</p>
        <a href="https://maps.app.goo.gl/HiHWaqkwDRJxnNfg8" target="_blank" style="color: white; text-decoration: none;">
            Blk 12 Lot 7 Phase 6-F Towerville Brgy Gaya Gaya 3023 San Jose del Monte, Philippines
        </a>

        <ul class="footer-links">
            <li><a href="#" id="openPrivacy">Terms and Policy</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>

        <div class="social-icons">
            <a href="https://www.facebook.com/macsmedicalclinic" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="https://wa.me/your-number" target="_blank"><i class="fab fa-whatsapp"></i></a>
        </div>
    </div>
</footer>

<!-- Privacy Policy Modal -->
<div id="privacyModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h2>Terms & Policy</h2>
    <p>Welcome to MACS Medical Clinic. By accessing our services, you agree to comply with the following Terms and Conditions. Please read them carefully before availing of our medical services.</p>
    <p><strong>General Terms 1.1.</strong> MACS Medical Clinic provides healthcare services, including consultations, diagnostic tests, and treatments, subject to availability and professional discretion. 1.2. These terms apply to all patients, visitors, and individuals accessing our services online or in person. 1.3. We reserve the right to modify these terms at any time. Updated terms will be posted on our website and take immediate effect upon publication.</p>
    <p><strong>Appointments and Cancellations 2.1.</strong>Patients are encouraged to schedule appointments in advance to ensure timely service. 2.2. Cancellations should be made at least 24 hours in advance. Failure to do so may result in a cancellation fee. 2.3. The clinic reserves the right to reschedule or cancel appointments due to unforeseen circumstances.  </p>
    <p><strong>Medical Consultation and Treatment 3.1.</strong>All consultations and treatments are based on medical necessity and the professional judgment of our licensed healthcare providers. 3.2. The clinic does not guarantee specific medical outcomes. 3.3. Patients must provide accurate and complete medical history and disclose any pre-existing conditions.</p>
    <p><strong>Fees and Payments 4.1</strong>All medical services are subject to applicable fees, which must be paid at the time of service unless prior arrangements have been made. 4.2. We accept cash and approved health insurance plans. 4.3. Patients are responsible for verifying their insurance coverage and settling any non-covered charges.</p>
    <p><strong>Privacy and Confidentiality 5.1.</strong>Patient information is handled in compliance with data privacy laws and confidentiality policies. 5.2. Medical records will not be shared with third parties without patient consent, except as required by law. </p>
    <p><strong>Patient Responsibilities 6.1.</strong>Patients must provide accurate personal and medical information. 6.2. Patients should follow prescribed treatment plans and instructions provided by healthcare professionals. 6.3. Any disruptive or inappropriate behavior within the clinic premises may result in refusal of service.</p>
    <p><strong>Liability Disclaimer 7.1.</strong>MACS Medical Clinic shall not be liable for any indirect, incidental, or consequential damages arising from the use of its services. 7.2. While we strive to provide high-quality medical care, patients understand that medical treatment involves inherent risks.</p>
    <p><strong>
For any questions regarding these Terms and Conditions, please contact us at (+63) 920 929 1762.

Thank you for choosing MACS Medical Clinic for your healthcare needs</strong></p>
  </div>
</div>

<!-- Font Awesome for Icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
    const modal = document.getElementById("privacyModal");
    const btn = document.getElementById("openPrivacy");
    const span = document.getElementsByClassName("close")[0];

    // Open the modal when "Privacy Policy" is clicked
    btn.onclick = function () {
        modal.style.display = "block";
    }

    // Close the modal when the "X" button is clicked
    span.onclick = function () {
        modal.style.display = "none";
    }

    // Close the modal when clicking outside the modal
    window.onclick = function (event) {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    }
</script>

</body>
</html>
