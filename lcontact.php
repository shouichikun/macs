<?php
    session_start();
    include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mac's Medical Clinic</title>
    <link href="macs.jpg" rel="icon" />
    <link href="macs.jpg" rel="apple-touch-icon" />
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
      rel="stylesheet"
    />

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 50px;
            padding: 50px;
            margin-top: 10%;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .form-container,
        .info-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            width: 45%;
            box-sizing: border-box;
        }

        .form-container form {
            display: flex;
            flex-direction: column;
        }

        .form-container label {
            margin-bottom: 5px;
            font-weight: 600;
        }

        .form-container input,
        .form-container textarea {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
            font-family: inherit;
            box-sizing: border-box;
        }

        .form-container button {
            background-color: #007bff;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .form-container button:hover {
            background-color: #0056b3;
        }

        .info-container h2 {
            color: #002855;
            margin-top: 0;
        }

        .info-container p {
            margin: 10px 0;
            font-size: 1rem;
        }

        .icon {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
        }

        .icon img {
            width: 24px;
            height: 24px;
        }

        .icon a {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: inherit;
        }

        .icon a p {
            margin: 0;
        }

        footer {
            background-color: #fdfdfd;
            color: black;
            text-align: center;
            padding: 15px 0;
            margin-top: 50px;
            font-size: 16px;
            width: 100%;
        }

        #thankYouModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        #thankYouModal .modal-content {
            background: white;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            max-width: 90%;
            box-sizing: border-box;
        }

        .name-row {
            display: flex;
            gap: 15px;
            justify-content: space-between;
        }

        .name-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Responsive styles */
        @media (max-width: 900px) {
            .container {
                flex-direction: column;
                padding: 20px;
                margin-top: 5%;
            }

            .form-container,
            .info-container {
                width: 100%;
            }

            .name-row {
                flex-direction: column;
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .form-container input,
            .form-container textarea,
            .form-container button {
                font-size: 0.9rem;
            }

            .info-container p,
            .info-container h2,
            footer {
                font-size: 0.9rem;
            }

            .icon img {
                width: 20px;
                height: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <form id="contactForm">
                <div class="name-row">
                    <div class="name-group">
                        <label>First Name</label>
                        <input
                            type="text"
                            name="first_name"
                            placeholder="First Name"
                            required
                        />
                    </div>
                    <div class="name-group">
                        <label>Last Name</label>
                        <input
                            type="text"
                            name="last_name"
                            placeholder="Last Name"
                            required
                        />
                    </div>
                </div>

                <label>Your email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Your email"
                    required
                />

                <label>Subject</label>
                <input
                    type="text"
                    name="subject"
                    placeholder="Subject"
                    required
                />

                <label>Your message (optional)</label>
                <textarea
                    name="message"
                    placeholder="Your message"
                    rows="5"
                ></textarea>

                <button type="submit">Submit</button>
            </form>
        </div>

        <div class="info-container">
            <h2>LOCATION</h2>
            <p>
                Blk 12 Lot 7 Phase 6-F Towerville Brgy Gaya Gaya 3023 San Jose del
                Monte, Philippines
            </p>

            <div class="icon">
                <img src="con.png" alt="Phone Icon" />
                <p>(+63) 920 929 1762</p>
            </div>

            <div class="icon">
                <a
                    href="https://www.facebook.com/macsmedicalclinic"
                    target="_blank"
                >
                    <img src="face.jpg" alt="Facebook Icon" />
                    <p>Mac's Medical Clinic</p>
                </a>
            </div>

            <h3>Connect With Us</h3>
            <p>Follow us to get the latest updates.</p>
        </div>
    </div>

    <!-- Modal -->
    <div id="thankYouModal">
        <div class="modal-content">
            <h2>Thank you for sending a message!</h2>
            <button
                onclick="document.getElementById('thankYouModal').style.display='none'"
            >
                Close
            </button>
        </div>
    </div>

    <script>
        document
            .getElementById('contactForm')
            .addEventListener('submit', async function (e) {
                e.preventDefault();

                const form = e.target;
                const formData = new FormData(form);

                // Combine first_name and last_name into full name
                const firstName = formData.get('first_name') || '';
                const lastName = formData.get('last_name') || '';
                const fullName = `${firstName} ${lastName}`.trim();

                // Delete first and last name from FormData, then append combined full name
                formData.delete('first_name');
                formData.delete('last_name');
                formData.append('name', fullName);

                try {
                    const response = await fetch(
                        'https://formspree.io/f/mpwdqely',
                        {
                            method: 'POST',
                            headers: { Accept: 'application/json' },
                            body: formData,
                        }
                    );

                    if (response.ok) {
                        form.reset();
                        document.getElementById('thankYouModal').style.display =
                            'flex';
                    } else {
                        alert('Something went wrong.');
                    }
                } catch (error) {
                    alert('Error submitting form.');
                }
            });
    </script>

    <?php include 'footer.php'; ?>
    <?php include 'chat.php'; ?>
</body>
</html>
