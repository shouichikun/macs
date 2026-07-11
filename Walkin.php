<?php
session_start();
error_reporting(E_ALL);
include('includes/dbconn.php');

if (strlen($_SESSION['vpmsaid']) == 0) {
    header('location:logout.php');
    exit();
}

if (isset($_POST['submit-vehicle'])) {
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $ownername = $firstName . ' ' . $lastName;

    $ownercontno = $_POST['ownercontno'];
    $Email = isset($_POST['Email']) ? $_POST['Email'] : '';

    if (empty($Email)) {
        echo "<script>alert('Email is required!');</script>";
        exit();
    }

    $Email = filter_var($Email, FILTER_SANITIZE_EMAIL);
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!');</script>";
        exit();
    }

    $appointmentType = $_POST['appointmentType'];
    $labTestType = $_POST['labTestType'] ?? '';
    $subTestType = '';
    $otherRequest = $_POST['otherRequest'] ?? '';

    if ($appointmentType === 'Laboratory Test') {
        switch ($labTestType) {
            case 'Hematology':
                $subTestType = $_POST['hematologyTest'] ?? '';
                break;
            case 'Serology':
                $subTestType = $_POST['serologyTest'] ?? '';
                break;
            case 'Chemistry':
                $subTestType = $_POST['chemistryTest'] ?? '';
                break;
            case 'Microscopy':
                $subTestType = $_POST['microscopyTest'] ?? '';
                break;
        }
    }

    $height = isset($_POST['height']) && is_numeric($_POST['height']) ? $_POST['height'] : NULL;
    $weight = isset($_POST['weight']) && is_numeric($_POST['weight']) ? $_POST['weight'] : NULL;

    if ($height === NULL || $weight === NULL) {
        echo "<script>alert('Invalid height or weight input! Please enter valid numbers.');</script>";
    } else {
        $stmt = $con->prepare("INSERT INTO walkin (OwnerName, OwnerContactNumber, Email, appointmentType, labTestType, subTestType, height, weight, otherRequest) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssdds", $ownername, $ownercontno, $Email, $appointmentType, $labTestType, $subTestType, $height, $weight, $otherRequest);

        if ($stmt->execute()) {
            echo "<script>alert('Patient\'s Detail has been added successfully!'); window.location.href ='dashboard.php';</script>";
        } else {
            echo "<script>alert('Something went wrong: " . $stmt->error . "');</script>";
        }

        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Walk In</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
</head>
<body>

<?php include 'includes/navigation.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="dashboard.php"><em class="fa fa-home"></em></a></li>
            <li class="active">Walk In Patients</li>
        </ol>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">Walk In Patients</div>
        <div class="panel-body">
            <div class="col-md-12">
                <form method="POST">
                <div class="form-group">
               <label>Patient's First Name</label>
                 <input type="text" class="form-control" placeholder="Enter First Name" name="first_name" required>
                </div>
                <div class="form-group">
                <label>Patient's Last Name</label>
                <input type="text" class="form-control" placeholder="Enter Last Name" name="last_name" required>
                </div>

                    <div class="form-group">
                        <label>Patient's Contact Number</label>
                        <input type="text" class="form-control" placeholder="Enter Here.." maxlength="10" pattern="[0-9]+" name="ownercontno" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" placeholder="Enter Here.." name="Email" required>
                    </div>

                    <div class="form-group">
                        <label>Height (ft)</label>
                        <input type="number" step="0.1" class="form-control" placeholder="Enter height in feet.." name="height" required>
                    </div>

                    <div class="form-group">
                        <label>Weight (kg)</label>
                        <input type="number" step="0.1" class="form-control" placeholder="Enter weight in kg.." name="weight" required>
                    </div>

                    <div class="form-group">
                        <label for="appointmentType">Appointment Type:</label>
                        <select name="appointmentType" id="appointmentType" class="form-control" required>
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

                    </div>

                    <div id="labTestContainer" class="form-group" style="display: none;">
                        <label for="labTestType">Select Laboratory Test:</label>
                        <select name="labTestType" id="labTestType" class="form-control">
                            <option value="">Select</option>
                            <option value="Hematology">Hematology</option>
                            <option value="Serology">Serology</option>
                            <option value="Chemistry">Chemistry</option>
                            <option value="Microscopy">Microscopy</option>
                        </select>
                    </div>

                    <!-- Lab Sub-options -->
                    <div class="form-group lab-sub-options" id="hematologyOptions" style="display: none;">
                        <label>Select Hematology Test:</label>
                        <select class="form-control" name="hematologyTest">
                            <option value="">Select</option>
                            <option value="CBC">CBC</option>
                            <option value="Hemoglobin">Hemoglobin</option>
                            <option value="Hematocrit">Hematocrit</option>
                            <option value="Platelet Count">Platelet Count</option>
                            <option value="Smear">Smear</option>
                            <option value="Blood Typing">Blood Typing</option>
                            <option value="RH Typing">RH Typing</option>
                        </select>
                    </div>

                    <div class="form-group lab-sub-options" id="serologyOptions" style="display: none;">
                        <label>Select Serology Test:</label>
                        <select class="form-control" name="serologyTest">
                            <option value="">Select</option>
                            <option value="HBsAg">HBsAg</option>
                            <option value="Anti-Hav(IgG/IgM)">Anti-Hav(IgG/IgM)</option>
                            <option value="T3/T4">T3/T4</option>
                            <option value="FT3/FT4">FT3/FT4</option>
                            <option value="Widal Test">Widal Test</option>
                            <option value="Typhidot">Typhidot</option>
                            <option value="Dengue Blot">Dengue Blot</option>
                        </select>
                    </div>

                    <div class="form-group lab-sub-options" id="chemistryOptions" style="display: none;">
                        <label>Select Chemistry Test:</label>
                        <select class="form-control" name="chemistryTest">
                            <option value="">Select</option>
                            <option value="FBS/RBS">FBS/RBS</option>
                            <option value="BUN">BUN</option>
                            <option value="Creatinine">Creatinine</option>
                            <option value="Uric Acid">Uric Acid</option>
                            <option value="Cholesterol">Cholesterol</option>
                            <option value="Triglycerides">Triglycerides</option>
                            <option value="HDL/LDL/VLDL">HDL/LDL/VLDL</option>
                            <option value="SGOT">SGOT</option>
                        </select>
                    </div>

                    <div class="form-group lab-sub-options" id="microscopyOptions" style="display: none;">
                        <label>Select Microscopy Test:</label>
                        <select class="form-control" name="microscopyTest">
                            <option value="">Select</option>
                            <option value="Urinalysis">Urinalysis</option>
                            <option value="Fecalysis">Fecalysis</option>
                            <option value="Pregnancy Test">Pregnancy Test</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success" name="submit-vehicle">Submit</button>
                    <button type="reset" class="btn btn-default">Reset</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("appointmentType").addEventListener("change", function () {
            let labTestContainer = document.getElementById("labTestContainer");
            hideAllSubOptions();
            labTestContainer.style.display = this.value === "Laboratory Test" ? "block" : "none";
        });

        document.getElementById("labTestType").addEventListener("change", function () {
            hideAllSubOptions();
            let selected = this.value.toLowerCase();
            let section = document.getElementById(selected + "Options");
            if (section) section.style.display = "block";
        });

        function hideAllSubOptions() {
            document.querySelectorAll(".lab-sub-options").forEach(function (el) {
                el.style.display = "none";
            });
        }

         document.getElementById("appointmentType").addEventListener("change", function () {
        const otherInput = document.getElementById("othersInputContainer");
        otherInput.style.display = this.value === "Others" ? "block" : "none";

        const labTestContainer = document.getElementById("labTestContainer");
        hideAllSubOptions();
        labTestContainer.style.display = this.value === "Laboratory Test" ? "block" : "none";
    });
    </script>   

    <?php include 'includes/footer.php'; ?>

</div>

<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>

</body>
</html>
