<?php
session_start();
include 'uheader.php';

// Ensure the page uses UTF-8 encoding for better compatibility
header('Content-Type: text/html; charset=utf-8');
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
        *{
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            text-align: center;
            border: 2px solid black;
            width: 400px;
            margin: 160px auto;
        }
        input, select {
            width: 90%;
            margin: 10px 0;
            padding: 12px;
            border: 2px solid black;
            border-radius: 20px;
            font-size: 16px;
            text-align: center;
        }
        button {
            background: blue;
            color: white;
            border: none;
            cursor: pointer;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 20px;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }
        button:hover {
            background: darkblue;
        }
        #successModal {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border: 1px solid black;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            z-index: 1000;
        }
        #successModal button {
            background: green;
        }

          #loadingOverlay {
    display: none;
    position: fixed;
    top:0; left:0; right:0; bottom:0;
    background: rgba(255,255,255,0.7);
    z-index: 2000;
    text-align: center;
    padding-top: 200px;
    font-size: 24px;
    color: #333;
  }
       /* Existing styles remain unchanged */
.container {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
    text-align: center;
    border: 2px solid black;
    width: 400px;
    margin: 160px auto;
}

/* Responsive tweaks */
@media (max-width: 500px) {
    .container {
        width: 90%;
        margin: 120px auto;
        padding: 20px;
    }

    input, select, button {
        width: 100%;
        font-size: 14px;
    }

    input[type="datetime-local"] {
        font-size: 14px;
    }

    button {
        padding: 10px 15px;
    }

    #successModal {
        width: 80%;
        padding: 15px;
    }

    #loadingOverlay {
        font-size: 18px;
        padding-top: 150px;
    }
}
 
    </style>
</head>
<body>
    <div id="loadingOverlay">Submitting....</div>

<div class="container">
    <h2>Book an Appointment</h2>

    <form id="reservationForm" method="post">
        <input type="text" name="FirstName" placeholder="First Name" required>
        <input type="text" name="LastName" placeholder="Last Name" required>
        <input type="text" name="OwnerContactNumber" placeholder="Contact Number" required maxlength="11">
        <input type="email" name="Email" placeholder="Email" required>
        <label for="appointmentDate">Appointment Date</label>
        <input type="datetime-local" name="datetime" placeholder="Appointment Date" required>
        <input type="number" step="0.1" name="height" placeholder="Height (ft) e.g (5.7)">
        <input type="number" step="0.1" name="weight" placeholder="Weight (kg)">
        

   

        <label for="appointmentType">Appointment Type:</label>
<select name="appointmentType" id="appointmentType" required onchange="toggleLabTest(this.value)">
    <option value="">Select</option>
    <option value="Consultation">Consultation</option>
    <option value="Laboratory Test">Laboratory Test</option>
    <option value="X-Ray">X-Ray</option>
    <option value="CBC">CBC</option>
    <option value="Ultrasound">Ultrasound</option>
    <option value="Others">Others</option>
</select>

<!-- New input field for "Others" -->
<div id="othersInputContainer" style="display: none;">
<input type="text" name="otherRequest" placeholder="Other Requests (Optional)">
</div>

     
        

        <div id="labTestContainer" style="display: none;">
            <label for="labTestType">Select Laboratory Test:</label>
            <select name="labTestType" id="labTestType" onchange="showSubOptions(this.value)">
                <option value="">Select</option>
                <option value="Hematology">Hematology</option>
                <option value="Serology">Serology</option>
                <option value="Chemistry">Chemistry</option>
                <option value="Microscopy">Microscopy</option>
            </select>
        </div>

        <div id="subTestContainer" style="display: none;">
            <label for="subTestType">Select Specific Test:</label>
            <select name="subTestType" id="subTestType">
                <option value="">Select</option>
            </select>
        </div>

        <button type="submit">Submit</button>
    </form>
</div>

<!-- Success Modal -->
<div id="successModal">
    <h3>Your reservation is complete!</h3>
    <p>Please Check Your Email</p>
    <button onclick="closeModal()">OK</button>
</div>

<script>
document.getElementById("appointmentType").addEventListener("change", function () {
    var labTestContainer = document.getElementById("labTestContainer");
    var subTestContainer = document.getElementById("subTestContainer");

    if (this.value === "Laboratory Test") {
        labTestContainer.style.display = "block";
    } else {
        labTestContainer.style.display = "none";
        subTestContainer.style.display = "none";
    }
});


document.getElementById("appointmentType").addEventListener("change", function () {
    var labTestContainer = document.getElementById("labTestContainer");
    var subTestContainer = document.getElementById("subTestContainer");
    var othersInputContainer = document.getElementById("othersInputContainer");

    if (this.value === "Laboratory Test") {
        labTestContainer.style.display = "block";
    } else {
        labTestContainer.style.display = "none";
        subTestContainer.style.display = "none";
    }

    // Show "Others" input
    if (this.value === "Others") {
        othersInputContainer.style.display = "block";
    } else {
        othersInputContainer.style.display = "none";
    }
});





function showSubOptions(testType) {
    const subTestType = document.getElementById('subTestType');
    const subTestContainer = document.getElementById('subTestContainer');
    subTestContainer.style.display = testType ? 'block' : 'none';

    let options = '<option value="">Select</option>';

    // Populate options based on the test type
    if (testType === 'Hematology') {
        options += `<option value="CBC">CBC</option>
                    <option value="Heoglobin">Heoglobin</option>
                    <option value="Hematocrit">Hematocrit</option>
                    <option value="Platelet Count">Platelet Count</option>
                    <option value="Smear">Smear</option>
                    <option value="Blood Typing">Blood Typing</option>
                    <option value="RH ">RH Typing</option>`;

    } else if (testType === 'Serology') {
        options += `<option value="HBsAg">HBsAg</option>
                    <option value="Anti-Hav">Anti-Hav(IgG/IgM)</option>
                    <option value="T3">T3</option>
                    <option value="T4">T4</option>
                    <option value="Widal Test">Widal Test</option>
                    <option value="Typhidot">Typhidot</option> 
                    <option value="Dengue Blot">Dengue Blot</option>`;
    } else if (testType === 'Chemistry') {
        options += `<option value="FBS">FBS</option>
                    <option value="RBS">RBS</option>
                    <option value="Creatinine">Creatinine</option>
                    <option value="Uric Acid">Uric Acid</option>
                    <option value="Cholesterol">Cholesterol</option>
                    <option value="Tringiyceriders">|Tringiyceriders</option>
                    <option value="HDL">HDL</option>
                    <option value="LDL">LDL</option>
                    <option value="VDL">VDL</option>
                    <option value="SGOT">SGOT</option>`;
    } else if (testType === 'Microscopy') {
        options += `<option value="Urinalysis">Urinalysis</option>
                    <option value="PT">Pregnancy Test</option>
                    <option value="Fecalysis">Fecalysis</option>`;
    }

    subTestType.innerHTML = options;
}

document.getElementById("reservationForm").addEventListener("submit", function (e) {
    e.preventDefault(); // Prevent form submission (to avoid page refresh)

    const formEl = this;

  document.getElementById("reservationForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const formEl = this;
    const formData = new FormData(formEl);

    // Show loading immediately
    document.getElementById("loadingOverlay").style.display = "block";

    // Send email and DB requests concurrently
    Promise.all([
        fetch('send_email.php', { method: 'POST', body: formData }),
        fetch('send_to_db.php', { method: 'POST', body: formData })
    ])
    .then(async ([emailRes, dbRes]) => {
        document.getElementById("loadingOverlay").style.display = "none";

        if (!emailRes.ok || !dbRes.ok) {
            throw new Error("Submission failed.");
        }

        const emailData = await emailRes.json();
        const dbData = await dbRes.json();

        if (emailData.status !== "success" || dbData.status !== "success") {
            throw new Error(emailData.message || dbData.message);
        }

        // Show success modal ASAP
        document.getElementById("successModal").style.display = "block";
    })
    .catch(error => {
        document.getElementById("loadingOverlay").style.display = "none";
        console.error("Error:", error);
        alert("Error: " + error.message);
    });
});



});

// Function to close the modal
function closeModal() {
    document.getElementById("successModal").style.display = "none";
    location.reload(); // This will refresh the page
}

</script>
<?php include 'chat.php'; ?>

<?php include 'ufooter.php'; ?>

</body>
</html>
