<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "macs";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle restore action
if (isset($_POST['action']) && isset($_POST['id'])) {
    if ($_POST['action'] == 'restore') {
        $id = intval($_POST['id']);
        $sql = "UPDATE appointments SET status='Pending' WHERE id=$id";
        $conn->query($sql);
    }
}

// Fetch denied appointments
$sql_denied = "SELECT id, name, email, DATE_FORMAT(datetime, '%m/%d/%y') as date, DATE_FORMAT(datetime, '%r') as time, status 
               FROM appointments WHERE status = 'Denied' ORDER BY datetime DESC";
$result_denied = $conn->query($sql_denied);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archived Appointments</title>
    <style>
        body {
            background-color: #f9f9f9;
            font-family: "Roboto", sans-serif;
        }
        .container {
            max-width: 850px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 10px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #d9534f;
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
            background-color: #d9534f;
            color: white;
        }
        .button-container {
            display: flex;
            gap: 10px;
        }
        .restore-button {
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 10px;
            transition: background-color 0.3s;
            color: white;
            font-weight: bold;
            background-color: #ffa500;
        }
        .restore-button:hover {
            background-color: #ff8c00;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Archived Appointments</h1>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result_denied->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['OwnerName']) ?></td>
                    <td><?= htmlspecialchars($row['Email']) ?></td>
                    <td><?= htmlspecialchars($row['OwnerContactNumber']) ?></td>
                    <td><?= htmlspecialchars($row['date']) ?></td>
                    <td><?= htmlspecialchars($row['time']) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" name="action" value="restore" class="restore-button">Restore</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
