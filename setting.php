<?php
    session_start();
    error_reporting(0);
    include('includes/dbconn.php');

    if (strlen($_SESSION['vpmsaid']==0)) {
        header('location:logout.php');
    } else {
        if(isset($_POST['set-settings'])){
            $adminid=$_SESSION['vpmsaid'];
            $cname=$_POST['cname'];
            $cemail=$_POST['cemail'];
            $cwebsite=$_POST['cwebsite'];
            $caddress=$_POST['caddress'];
        
            $query=mysqli_query($con, "UPDATE settings set c_name ='$cname', c_email='$cemail', c_website='$cwebsite', c_address='$caddress' where ID='$adminid'");
            if ($query) {
                $msg="Settings have been updated.";
            } else {
                $msg="Something went wrong.";
            }
        }

        // Handle Profile Picture Update
        if(isset($_FILES['profile-picture'])){
            $file = $_FILES['profile-picture'];
            $targetDir = "uploads/profile_pictures/"; // Set the upload directory
            $targetFile = $targetDir . basename($file["name"]);

            // Check if the file is an image
            if (getimagesize($file["tmp_name"]) !== false) {
                if (move_uploaded_file($file["tmp_name"], $targetFile)) {
                    // Update the database with the new profile picture URL
                    $userId = $_SESSION['vpmsaid'];
                    $query = "UPDATE users SET profile_picture = '$targetFile' WHERE id = '$userId'";
                    if (mysqli_query($con, $query)) {
                        $msg = "Profile picture updated successfully.";
                    } else {
                        $msg = "Error updating profile picture.";
                    }
                } else {
                    $msg = "Error uploading the file.";
                }
            } else {
                $msg = "The file is not an image.";
            }
        }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Settings</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/styles.css?v=<?php echo time(); ?>" rel="stylesheet">
    <!-- Custom Font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
    <style>
        .profile-picture-container {
            position: relative;
            display: inline-block;
        }
        .profile-picture-container img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
        }
        .profile-picture-container .edit-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            font-size: 30px;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: none; /* Hide the button by default */
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .profile-picture-container:hover .edit-button {
            display: flex; /* Show the "+" when the image is hovered */
        }
    </style>
</head>
<body>
    <?php include 'includes/navigation.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
        <div class="row">
            <ol class="breadcrumb">
                <li><a href="dashboard.php">
                    <em class="fa fa-home"></em>
                </a></li>
                <li class="active">Company Settings</li>
            </ol>
        </div><!--/.row-->
        
        <div class="panel panel-default">
            <div class="panel-heading">Settings</div>
            <div class="panel-body">

                <div class="col-md-12">
                    <?php if($msg) echo "<div class='alert bg-info' role='alert'>
                    <em class='fa fa-lg fa-check'>&nbsp;</em> $msg</div>"; ?>

                    <form method="POST" enctype="multipart/form-data">

                        <?php
                        $adminid=$_SESSION['vpmsaid'];
                        $ret=mysqli_query($con,"SELECT * from settings where ID='$adminid'");
                        while ($row=mysqli_fetch_array($ret)) {
                        ?>
                        
                        <p style="color:red;"><?php echo "Last Updated On: ", $row['last_update'];  ?></p>

                        <div class="col-lg-6">
                            <label>Company Name</label>
                            <input type="text" class="form-control" value="<?php echo $row['c_name'];?>" name="cname" required>
                        </div>

                        <div class="col-lg-6">
                            <label>Company Email</label>
                            <input type="email" class="form-control" value="<?php echo $row['c_email'];?>" name="cemail" required>
                        </div>

                        <div class="col-lg-6">
                            <label>Website</label>
                            <input type="text" class="form-control" name="cwebsite" value="<?php echo $row['c_website'];?>" required>
                        </div>

                        <div class="col-lg-6">
                            <label>Address</label>
                            <input type="text" class="form-control" name="caddress" value="<?php echo $row['c_address'];?>" required>
                        </div>

                        <!-- Profile Picture Section -->
                        <div class="col-lg-6">
                            <label>Profile Picture</label>
                            <div class="profile-picture-container">
                                <img src="<?php echo $row['profile_picture'] ? $row['profile_picture'] : 'uploads/default-avatar.jpg'; ?>" id="profile-picture" class="img-thumbnail" alt="Profile Picture">
                                <div class="edit-button" onclick="document.getElementById('profile-upload').click();">+</div>
                                <input type="file" id="profile-upload" name="profile-picture" accept="image/*" style="display:none;" onchange="this.form.submit();">
                            </div>
                        </div>

                        <center>
                            <button type="submit" class="btn btn-info" name="set-settings">Make Changes</button>
                        </center>

                        <?php } ?>
                    </form>
                </div><!--/.col-md-12-->
            </div><!--/.panel-body-->
        </div><!--/.panel-->
    </div><!--/.main-->

    <?php include 'includes/footer.php'; ?>

    <script src="js/jquery-1.11.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/custom.js"></script>
</body>
</html>
<?php } ?>