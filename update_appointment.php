<?php
session_start();
include('includes/dbconn.php');

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["parking_number"]) && isset($_POST["action"])) {
    $parkingNumber = $_POST["parking_number"];
    $action = $_POST["action"];

    if ($action == "confirm") {
        // Correct column names and fix syntax error
        $query = "INSERT INTO walkin (OwnerName, OwnerContactNumber, date, Email) 
                  SELECT OwnerName, OwnerContactNumber, created_at, Email 
                  FROM appointments WHERE id = ?";

        $stmt = $con->prepare($query);
        
        if (!$stmt) {
            die("Error in prepare: " . $con->error);
        }

        // Bind as integer since `id` is an int
        $stmt->bind_param("i", $parkingNumber);

        if ($stmt->execute()) {
            // Delete the appointment after successful insertion
            $deleteQuery = "DELETE FROM appointments WHERE id = ?";
            $deleteStmt = $con->prepare($deleteQuery);

            if (!$deleteStmt) {
                die("Error in delete prepare: " . $con->error);
            }

            $deleteStmt->bind_param("i", $parkingNumber);
            $deleteStmt->execute();

            echo "redirect"; // Tells AJAX to redirect
        } else {
            die("Execution error: " . $stmt->error);
        }
    } elseif ($action == "deny") {
        echo "error";
    }
} else {
    echo "invalid";
}

$con->close();
?>
