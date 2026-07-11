<?php
session_start();
error_reporting(E_ALL);
include('includes/dbconn.php');

if (strlen($_SESSION['vpmsaid']) == 0) {
    header('location:logout.php');
} else {

    if (isset($_POST['submit-vehicle'])) {
        $parkingnumber = mt_rand(10000, 99999);
        $ownername = $_POST['ownername'];
        $ownercontno = $_POST['ownercontno'];
        $email = $_POST['catename']; // Assuming this field is for email

        // Corrected SQL Query
		$query = mysqli_query($con, "INSERT INTO Walkin(OwnerName, OwnerContactNumber, Email) VALUES ('$ownername', '$ownercontno', '$email')");

        if ($query) {
            echo "<script>alert('Vehicle Entry Detail has been added'); window.location.href ='dashboard.php';</script>";
        } else {
            echo "<script>alert('Something Went Wrong: " . mysqli_error($con) . "');</script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VPS</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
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
                        <label>Patient's Full Name</label>
                        <input type="text" class="form-control" placeholder="Enter Here.." name="ownername" required>
                    </div>

                    <div class="form-group">
                        <label>Patient's Contact</label>
                        <input type="text" class="form-control" placeholder="Enter Here.." maxlength="10" pattern="[0-9]+" name="ownercontno" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" placeholder="Enter Here.." name="catename" required>
                    </div>

                    <button type="submit" class="btn btn-success" name="submit-vehicle">Submit</button>
                    <button type="reset" class="btn btn-default">Reset</button>
                </form>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

</div>

<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>

</body>
</html>

<?php } ?>