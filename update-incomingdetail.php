<?php 
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('includes/dbconn.php');

// Check if session exists
if (!isset($_SESSION['vpmsaid']) || empty($_SESSION['vpmsaid'])) {
    header('location:logout.php');
    exit();
}

// Set timezone for accurate time
date_default_timezone_set('Asia/Manila');

// Check if updateid is set
if (!isset($_GET['updateid']) || empty($_GET['updateid']) || !is_numeric($_GET['updateid'])) {
    die("Invalid request: No patient ID provided.");
}

$cid = intval($_GET['updateid']);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit-in'])) {
    // Ensure required fields are set
    if (empty($_POST['remark']) || empty($_POST['parkingcharge'])) {
        $_SESSION['msg'] = "All fields are required.";
        header("Location: patients.php");
        exit();
    }

    $remark = mysqli_real_escape_string($con, $_POST['remark']);
    $parkingcharge = mysqli_real_escape_string($con, $_POST['parkingcharge']);
    $status = "Out";

    // Update database using MySQL's NOW() for accurate timestamp
    $query = $con->prepare("UPDATE walkin SET Remark=?, Status=?, ParkingCharge=?, OutTime=NOW() WHERE ID=?");
    $query->bind_param("ssdi", $remark, $status, $parkingcharge, $cid);

    if ($query->execute()) {
        // Fetch the updated OutTime from the database for accurate display
        $stmt = $con->prepare("SELECT OutTime FROM walkin WHERE ID=?");
        $stmt->bind_param("i", $cid);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        // Format the OutTime in 12-hour format
        $outTimeFormatted = date('Y-m-d h:i A', strtotime($row['OutTime']));

        $_SESSION['msg'] = "Patient marked as OUT at $outTimeFormatted.";
        header("Location: patients.php"); // Redirect after update
        exit();
    } else {
        $_SESSION['msg'] = "Something went wrong: " . $query->error;
    }

    $query->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Patients</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/datatable.css" rel="stylesheet">
    <link href="css/datepicker3.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
</head>
<body>

<?php include 'includes/navigation.php'; ?>
<?php $page = "in-vehicle"; include 'includes/sidebar.php'; ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="dashboard.php"><em class="fa fa-home"></em></a></li>
            <li class="active">Patient Management</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <?php if (!empty($_SESSION['msg'])) {
                echo "<div class='alert bg-info' role='alert'>
                        <em class='fa fa-lg fa-warning'>&nbsp;</em> {$_SESSION['msg']}
                        <a href='#' class='pull-right'><em class='fa fa-lg fa-close'></em></a>
                      </div>";
                unset($_SESSION['msg']);
            } ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Patient Management</div>
                <div class="panel-body">
                    <div class="col-md-12">
                        <form method="POST">
                            <?php
                            $stmt = $con->prepare("SELECT * FROM walkin WHERE ID=?");
                            $stmt->bind_param("i", $cid);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($row = $result->fetch_assoc()) {
                            ?>
                                <div class="form-group">
                                    <label>Patient IN Time</label>
                                    <input type="text" class="form-control" value="<?php echo date('Y-m-d h:i A', strtotime($row['InTime'])); ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Patient Name</label>
                                    <input type="text" class="form-control" value="<?php echo $row['OwnerName']; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Patient Contact Number</label>
                                    <input type="text" class="form-control" value="<?php echo $row['OwnerContactNumber']; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Height (ft)</label>
                                    <input type="text" class="form-control" value="<?php echo !empty($row['height']) ? $row['height'] . ' ft' : 'N/A'; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Weight (kg)</label>
                                    <input type="text" class="form-control" value="<?php echo !empty($row['weight']) ? $row['weight'] . ' kg' : 'N/A'; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Appointment Type</label>
                                    <input type="text" class="form-control" value="<?php echo $row['appointmentType']; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Laboratory Type</label>
                                    <input type="text" class="form-control" value="<?php echo $row['labTestType']; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Test Type</label>
                                    <input type="text" class="form-control" value="<?php echo $row['subTestType']; ?>" readonly>
                                </div>

                                
                                <div class="form-group">
    <label>Other Request</label>
    <input type="text" class="form-control" value="<?php echo !empty($row['otherRequest']) ? $row['otherRequest'] : 'N/A'; ?>" readonly>
</div>


                                <div class="form-group">
                                    <label>Current Status</label>
                                    <input type="text" class="form-control" value="<?php echo ($row['Status'] == 'Out') ? 'Patient Out' : 'Patient In'; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Total Charge</label>
                                    <input type="number" class="form-control" name="parkingcharge" required>
                                </div>

                                <div class="form-group">
                                    <label>Remarks</label>
                                    <input type="text" class="form-control" name="remark" required>
                                </div>
                            <?php } else { ?>
                                <div class="alert alert-danger">Patient record not found.</div>
                            <?php } ?>

                            <button type="submit" class="btn btn-success" name="submit-in">Submit For Out-Going</button>
                            <button type="reset" class="btn btn-default">Reset</button>
                        </form>
                    </div> 
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>

<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/custom.js"></script>

</body>
</html>
