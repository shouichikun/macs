<?php
session_start();

// Only show errors in logs, not in output (to keep JSON clean)
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');

// Database config
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "macs";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve and sanitize inputs
    $firstName = $_POST['FirstName'] ?? '';
    $lastName = $_POST['LastName'] ?? '';
    $ownerName = trim($firstName . ' ' . $lastName);
    $ownerContactNumber = $_POST['OwnerContactNumber'] ?? '';
    $email = $_POST['Email'] ?? '';
    $datetime = $_POST['datetime'] ?? '';
    $height = $_POST['height'] ?? '';
    $weight = $_POST['weight'] ?? '';
    $appointmentType = $_POST['appointmentType'] ?? '';
    $labTestType = $_POST['labTestType'] ?? null;
    $subTestType = $_POST['subTestType'] ?? null;
    $otherRequest = $_POST['otherRequest'] ?? null;
    $status = 'Pending';

    // Validate required fields
    if (!$firstName || !$lastName || !$ownerContactNumber || !$email || !$datetime || !$height || !$weight || !$appointmentType) {
        echo json_encode(["status" => "error", "message" => "Missing required fields."]);
        exit;
    }

    // Updated query with `otherRequest`
    $sql = "INSERT INTO appointments 
        (OwnerName, OwnerContactNumber, Email, datetime, height, weight, appointmentType, labTestType, subTestType, otherRequest, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]);
        exit;
    }

    $stmt->bind_param("sssssssssss", $ownerName, $ownerContactNumber, $email, $datetime, $height, $weight, $appointmentType, $labTestType, $subTestType, $otherRequest, $status);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Appointment saved successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Execute failed: " . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}

$conn->close();
