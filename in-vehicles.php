<?php
session_start();
error_reporting(E_ALL);
include('includes/dbconn.php');

if (strlen($_SESSION['vpmsaid']) == 0) {
    header('location:logout.php');
} else {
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
    <link href="css/styles.css" rel="stylesheet">
</head>
<body>

<?php include 'includes/navigation.php'; ?>
<?php $page="in-vehicle"; include 'includes/sidebar.php'; ?>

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
                                <td>{$cnt}</td>
                                <td>{$row['OwnerName']}</td>
                                <td>{$row['OwnerContactNumber']}</td>
                                <td>{$row['Email']}</td>
                                <td><a href='update-incomingdetail.php?updateid={$row['Id']}' class='btn btn-sm btn-danger'>Take Action</a></td>
                              </tr>";
                        $cnt++;
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>No records found</td></tr>";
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
<?php } ?>
