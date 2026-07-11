<?php
header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'include/PHPMailer/PHPMailer.php';
require 'include/PHPMailer/SMTP.php';
require 'include/PHPMailer/Exception.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $OwnerName = $_POST['OwnerName'] ?? '';
    $contact = $_POST['OwnerContactNumber'] ?? '';
    $email = $_POST['Email'] ?? '';
    $datetime = $_POST['datetime'] ?? '';
    $height = $_POST['height'] ?? '';
    $weight = $_POST['weight'] ?? '';
    $appointmentType = $_POST['appointmentType'] ?? '';
    $labTestType = $_POST['labTestType'] ?? '';
    $subTestType = $_POST['subTestType'] ?? '';
    $otherRequest = $_POST['otherRequest'] ?? '';

    $mail = new PHPMailer(true);

    // Enable SMTP debug output (set to 0 to disable)
    $mail->SMTPDebug = 0;
    // Send debug output to PHP error log
    $mail->Debugoutput = function($str, $level) {
        error_log("PHPMailer debug level $level; message: $str");
    };

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'macsmedicalclinic@gmail.com'; // your Gmail
        $mail->Password   = 'qoallzojjswzphdt';             // App password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('macsmedicalclinic@gmail.com', "Mac's Medical Clinic");
      $mail->addAddress('macsmedicalclinic@gmail.com'); // Clinic receives the notification
if (!empty($email)) {
    $mail->addAddress($email); // Also send a confirmation copy to the user
}


        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Appointment Booking';
        $mail->Body    = "
            <h3>Appointment Details</h3>
            <p><strong>Name:</strong> {$OwnerName}</p>
            <p><strong>Contact:</strong> {$contact}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Appointment Date:</strong> {$datetime}</p>
            <p><strong>Height:</strong> {$height} ft</p>
            <p><strong>Weight:</strong> {$weight} kg</p>
            <p><strong>Appointment Type:</strong> {$appointmentType}</p>
            <p><strong>Lab Test Type:</strong> {$labTestType}</p>
            <p><strong>Sub Test Type:</strong> {$subTestType}</p>
            <p><strong>Other Request:</strong> {$otherRequest}</p>
        ";

        $mail->send();

        echo json_encode(['status' => 'success', 'message' => 'Email sent successfully']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Mailer Error: ' . $e->getMessage()]);
    }
}
?>
