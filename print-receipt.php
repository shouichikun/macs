<?php
    session_start();
    error_reporting(0);
    include('includes/dbconn.php');
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/datatable.css" rel="stylesheet">
    <link href="css/datepicker3.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
    
    <!-- Custom Font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
</head>
<body>

    <div class="col-lg-2"></div>
    <div class="col-lg-8">
        <a href="outgoing.php"><button class="btn btn-primary">Back</button></a>
        
        <?php
        $cid = $_GET['vid'];
        $ret = mysqli_query($con, "SELECT * FROM walkin WHERE ID='$cid'");
        
        while ($row = mysqli_fetch_array($ret)) {
        ?>
        
        <div id="exampl">
            <table id="dom-jqry" class="table table-striped table-bordered">
                <tr>
                    <th colspan="4" style="text-align: center; font-size:22px;"> Mac's Medical Clinic</th>
                </tr>

                <tr>
                    <th>Patient Name</th>
                    <td><?php echo $row['OwnerName']; ?></td>
                    </tr>
                    <tr>
                    <th>Patient Contact Number</th>
                    <td><?php echo $row['OwnerContactNumber']; ?></td>

                </tr>
                <tr>
                <th>Email</th>
                    <td><?php echo $row['Email']; ?></td>
        </tr>
                <tr>
                    <th>Patient Time IN</th>
                    <td><?php echo date('Y-m-d h:i A', strtotime($row['InTime'])); ?></td> <!-- ✅ 12-hour format -->
</tr>
                    <th>Current Status</th>
                    <td>
                        <?php  
                        if ($row['Status'] == "") {
                            echo "Incoming Patient";
                        } elseif ($row['Status'] == "Out") {
                            echo "Outgoing Patient";
                        }
                        ?>
                    </td>
                </tr>

                <?php if ($row['Remark'] != "") { ?>
                    
                <tr>
                    <th>Patient Out-Time</th>
                    <td><?php echo !empty($row['OutTime']) ? date('Y-m-d h:i A', strtotime($row['OutTime'])) : "Still Inside"; ?></td> <!-- ✅ 12-hour format -->
                 
                </tr>
                <tr>
                <th>Appointment Type</th>
                    <td><?php echo $row['appointmentType']; ?></td>
                    </tr>
                    <tr>
                <th>Laboratory Type</th>
                <td><?php echo $row['labTestType']; ?></td>
            </tr>
                </tr>
                <th>Test Type</th>
                    <td><?php echo $row['subTestType']; ?></td>
                <tr>
                    
                    <th>Height(ft)</th>
                    <td><?php echo $row['height']; ?></td>
                    </tr>
                    <tr>
                    <th>Weight(kg)</th>
                    <td><?php echo $row['weight']; ?></td>
                </tr>
              <tr>
                   <th>Others</th>
                    <td><?php echo $row['otherRequest']; ?></td>
              </tr>
        
                <tr>
                    <th>Total Charge</th>
                    <td><?php echo "₱ " . number_format($row['ParkingCharge'], 2); ?></td>
                    </tr>
                    <tr>
                    <th>Remarks</th>
                    <td colspan="3"><?php echo $row['Remark']; ?></td> 
                    
                </tr>
                <?php } ?>

                <tr>
                    <td colspan="4" style="text-align:center; cursor:pointer">
                        <i class="fa fa-print fa-4x" aria-hidden="true" onclick="CallPrint()"></i>
                    </td>
                </tr>
            </table>
        </div>
        
        <?php } ?>
    </div>

    <div class="col-lg-2"></div>

    <script>
        function CallPrint() {
            var prtContent = document.getElementById("exampl");
            var WinPrint = window.open('', '', 'left=0,top=0,width=800,height=900,toolbar=0,scrollbars=0,status=0');
            WinPrint.document.write(prtContent.innerHTML);
            WinPrint.document.close();
            WinPrint.focus();
            WinPrint.print();
            WinPrint.close();
        }
    </script> 

    <script src="js/jquery-1.11.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/chart.min.js"></script>
    <script src="js/chart-data.js"></script>
    <script src="js/easypiechart.js"></script>
    <script src="js/easypiechart-data.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap4.min.js"></script>
    <script src="js/bootstrap-datepicker.js"></script>
    <script src="js/custom.js"></script>
    <script>
        $(document).ready(function() {
            $('#example').DataTable();
        });
    </script>
</body>
</html>
