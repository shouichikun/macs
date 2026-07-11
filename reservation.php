<?php
session_start();
include('includes/dbconn.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the connection is established
if (!isset($con) || $con->connect_error) {
    die("Database connection failed: " . $con->connect_error);
}

// Fetch active reservations
$reservations = mysqli_query($con, "SELECT * FROM appointments");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css?v=<?php echo time(); ?>">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Appointment</title>

    <style>
        body {
            background-color: #f9f9f9;
            font-family: "Roboto", sans-serif;
        }
        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 10px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color:rgb(224, 38, 38);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
            color: #333;
        }
        th {
            background-color:rgb(55, 120, 232);
            color: white;
        }
        .button-container {
            display: flex;
            gap: 10px;
        }
        .confirm-button, .deny-button {
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 10px;
            transition: background-color 0.3s;
            color: white;
            font-weight: bold;
        }
        .confirm-button {
            background-color:rgb(29, 114, 233);
        }
        .confirm-button:hover {
            background-color:rgb(29, 114, 233);
        }
        .deny-button {
            background-color: #f44336;
        }
        .deny-button:hover {
            background-color: #d32f2f;
        }
        .disabled {
            background-color: #bbb !important;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
<?php include 'includes/navigation.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="container">
    <h1>Reservation Details</h1>
    <table>
        <thead>
            <tr>
                <th>Patient Name</th>
                <th>Contact Number</th>
                <th>Date & Time</th>
                <th>Email</th>
                <th>Height</th>
                <th>Weight</th>
                <th>Appointment Type</th>
                <th>Laboratory Test</th>
                <th>Test Type</th>
                <th>Others</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="reservation-table">
    <?php while ($row = mysqli_fetch_array($reservations)): ?>
        <tr id="row-<?= $row['id'] ?>">
            <td><?= htmlspecialchars($row['OwnerName']) ?></td>
            <td><?= htmlspecialchars($row['OwnerContactNumber']) ?></td>
            <td><?= htmlspecialchars($row['datetime']) ?></td>
            <td><?= htmlspecialchars($row['Email']) ?></td>
            <td><?= htmlspecialchars($row['height']) ?></td>
            <td><?= htmlspecialchars($row['weight']) ?></td>
            <td><?= htmlspecialchars($row['appointmentType']) ?></td>
            <td><?= htmlspecialchars($row['labTestType']) ?></td>
            <td><?= htmlspecialchars($row['subTestType']) ?></td>
            <td><?= htmlspecialchars($row['otherRequest'] ?? '') ?></td>
            <td class="button-container">
                <button onclick="updateReservationStatus('<?= $row['id'] ?>', 'confirm')" 
                        class="confirm-button" 
                        id="confirm-<?= $row['id'] ?>">Confirm</button>
                <button onclick="updateReservationStatus('<?= $row['id'] ?>', 'deny')" 
                        class="deny-button" 
                        id="deny-<?= $row['id'] ?>">Deny</button>
            </td>
        </tr>
    <?php endwhile; ?>
</tbody>

    </table>
</div>

<!-- AJAX Script -->
<script>
function updateReservationStatus(reservationId, action) {
    if (action === 'confirm') {
        if (!confirm("Are you sure you want to confirm this reservation?")) {
            return;
        }

        $.ajax({
            url: 'confirm_appointment.php',
            type: 'POST',
            data: { id: reservationId, action: action },
            dataType: 'json',
            success: function(data) {
                if (data.status === 'success') {
                    alert(data.message); // Clean success message
                    $("#row-" + reservationId).fadeOut(500, function() {
                        $(this).remove();
                    });
                } else {
                    alert("Error confirming reservation: " + data.message);
                }
            },
            error: function(xhr, status, error) {
                alert('Failed to connect to the server: ' + error);
            }
        });
    } else if (action === 'deny') {
        // Handle deny action here (optional)
        alert("Deny action will be implemented later.");
    }
}
</script>

</body>
</html>
<?php if (isset($con)) { mysqli_close($con); } ?>
