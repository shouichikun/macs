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

// Validate and fetch patient data
if (!isset($_GET['updateid']) || !is_numeric($_GET['updateid'])) {
    die("Error: Invalid or missing update ID.");
}

$cid = intval($_GET['updateid']);

// Fetch details using a prepared statement
$stmt = $con->prepare("SELECT * FROM walkin WHERE Id = ?");
$stmt->bind_param("i", $cid);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    die("Error: No data found for the given ID.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Outgoing Patient Details</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/datatable.css" rel="stylesheet">
    <link href="css/datepicker3.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/navigation.php'; ?>
    <?php $page="out-vehicle"; include 'includes/sidebar.php'; ?>

    <div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
        <div class="row">
            <ol class="breadcrumb">
                <li><a href="dashboard.php"><em class="fa fa-home"></em></a></li>
                <li class="active">Outgoing Patient Details</li>
            </ol>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">Patient Outgoing Details</div>
                    <div class="panel-body">
                        <div class="col-md-12">
                            <form>
                                <div class="form-group">
                                    <label>Patient IN Time</label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo date('Y-m-d h:i A', strtotime($row['InTime'])); ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Patient OUT Time</label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo !empty($row['OutTime']) ? date('Y-m-d h:i A', strtotime($row['OutTime'])) : 'Still Inside'; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Patient Name</label>
                                    <input type="text" class="form-control" value="<?php echo $row['OwnerName']; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Patient Contact</label>
                                    <input type="text" class="form-control" value="<?php echo $row['OwnerContactNumber']; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Height (ft)</label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo !empty($row['height']) ? $row['height'] . ' ft' : 'N/A'; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Weight (kg)</label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo !empty($row['weight']) ? $row['weight'] . ' kg' : 'N/A'; ?>" readonly>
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
                                    <label>Others</label>
                                    <input type="text" class="form-control" value="<?php echo $row['otherRequest']; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Current Status</label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo ($row['Status'] == 'Out') ? 'Patient Out' : 'Patient In'; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Total Charge</label>
                                    <input type="text" class="form-control" 
                                           value="₱ <?php echo number_format($row['ParkingCharge'], 2); ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Remarks</label>
                                    <input type="text" class="form-control" value="<?php echo $row['Remark']; ?>" readonly>
                                </div>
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
    <script src="js/chart.min.js"></script>
    <script src="js/chart-data.js"></script>
    <script src="js/easypiechart.js"></script>
    <script src="js/easypiechart-data.js"></script>
    <script src="js/bootstrap-datepicker.js"></script>
    <script src="js/custom.js"></script>
    <script>
        $(document).ready(function() {
            $('#example').DataTable();
        });
    </script>
</body>
</html>
