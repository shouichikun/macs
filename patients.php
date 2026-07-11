<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "macs";



// Create connection
$con = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Fetch and insert appointment into walkin
if (isset($_GET['from_appointment'])) {
    $appointmentId = intval($_GET['from_appointment']);

    $query = "SELECT * FROM appointments WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $appointmentId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $appointment = $result->fetch_assoc();

        // Debug: Output appointment data
        echo "<pre>";
        echo "Appointment Data:\n";
        print_r($appointment);
        echo "</pre>";

        // Check if subTestType exists in appointment
        $subTestType = isset($appointment['subTestType']) ? $appointment['subTestType'] : null;
        $otherRequest = $appointment['otherRequest'] ?? '';

        // Insert into walkin
        $insert = $con->prepare("INSERT INTO walkin 
            (OwnerName, OwnerContactNumber, Email, height, weight, appointmentType, labTestType, subTestType, otherRequest, Status, InTime)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'In', NOW())");
        
        $insert->bind_param("sssssssss",
            $appointment['OwnerName'],
            $appointment['OwnerContactNumber'],
            $appointment['Email'],
            $appointment['height'],
            $appointment['weight'],
            $appointment['appointmentType'],
            $appointment['labTestType'],
            $subTestType,
            $otherRequest
        );
        if ($insert->execute()) {
            echo "<script>alert('Patient inserted into walkin successfully.');</script>";
        } else {
            echo "<script>alert('Insert failed: " . $insert->error . "');</script>";
        }
    } else {
        echo "<script>alert('Appointment not found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Patients</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/datatable.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
</head>
<body>

<?php include 'includes/navigation.php'; ?>
<?php $page = "in-vehicle"; include 'includes/sidebar.php'; ?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="dashboard.php"><em class="fa fa-home"></em></a></li>
            <li class="active">Patient</li>
        </ol>
    </div>

    <div class="panel panel-default">
        <div class="panel-heading">PATIENTS</div>
        <div class="panel-body">
            <table id="example" class="table table-striped table-hover table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Height(ft)</th>
                        <th>Weight(kg)</th>
                        <th>Appointment Type</th>
                        <th>Laboratory Test</th>
                        <th>Test Type</th>
                        <th>Others</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $ret = mysqli_query($con, "SELECT * FROM walkin WHERE Status != 'Out' ORDER BY InTime DESC");
                $cnt = 1;

                if (mysqli_num_rows($ret) > 0) {
                    while ($row = mysqli_fetch_array($ret)) {
                        echo "<tr>
                        <td>" . $cnt . "</td>
                        <td>" . htmlspecialchars($row['OwnerName'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['OwnerContactNumber'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['Email'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['height'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['weight'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['appointmentType'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['labTestType'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['subTestType'] ?? '') . "</td>
                        <td>" . htmlspecialchars($row['otherRequest'] ?? '') . "</td>
                        <td><a href='update-incomingdetail.php?updateid=" . $row['id'] . "' class='btn btn-sm btn-danger'>Take Action</a></td>
                    </tr>";
                    
                        $cnt++;
                    }
                } else {
                    echo "<tr><td colspan='10' class='text-center'>No records found</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>

</body>
</html>
