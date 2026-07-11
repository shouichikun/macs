<?php
$host = "localhost"; // Change if necessary
$user = "root"; // Change if necessary
$password = ""; // Change if necessary
$database = "macs"; // Ensure it matches your database

$con = new mysqli($host, $user, $password, $database);

// Check connection
if ($con->connect_error) {
    die("Database connection failed: " . $con->connect_error);
} else {
    // Uncomment this for debugging:
    // echo "Connected to database successfully";
}
?>
