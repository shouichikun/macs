<?php
session_start();
include('includes/dbconn.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if ID and action are set
if (isset($_POST['id']) && isset($_POST['action']) && $_POST['action'] == 'confirm') {
    $appointmentId = intval($_POST['id']); // Ensure the ID is an integer

    // Get the data from the appointments table
    $sql = "SELECT * FROM appointments WHERE id = ?";
    if ($stmt = $con->prepare($sql)) {
        $stmt->bind_param("i", $appointmentId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Insert the data into the walkin table, including the otherRequest field
            $insertQuery = "INSERT INTO walkin 
                (OwnerName, OwnerContactNumber, Email, appointmentType, labTestType, subTestType, Status, InTime, height, weight, otherRequest) 
                VALUES (?, ?, ?, ?, ?, ?, 'Confirmed', NOW(), ?, ?, ?)";

            if ($insertStmt = $con->prepare($insertQuery)) {
                $insertStmt->bind_param(
                    "ssssssdds",
                    $row['OwnerName'],
                    $row['OwnerContactNumber'],
                    $row['Email'],
                    $row['appointmentType'],
                    $row['labTestType'],
                    $row['subTestType'],
                    $row['height'],
                    $row['weight'],
                    $row['otherRequest']
                );

                if ($insertStmt->execute()) {
                    // Now delete the appointment
                    $deleteQuery = "DELETE FROM appointments WHERE id = ?";
                    if ($deleteStmt = $con->prepare($deleteQuery)) {
                        $deleteStmt->bind_param("i", $appointmentId);
                        $deleteStmt->execute();
                        $deleteStmt->close();

                        echo json_encode(['status' => 'success', 'message' => 'Appointment is confirmed']);
                    } else {
                        echo json_encode(['status' => 'error', 'message' => 'Error preparing delete query: ' . $con->error]);
                    }
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Error inserting into walkin: ' . $insertStmt->error]);
                }

                $insertStmt->close();
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error preparing insert: ' . $con->error]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Appointment not found']);
        }

        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error preparing select: ' . $con->error]);
    }

    $con->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>
