<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "macs";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, name, email, DATE_FORMAT(datetime, '%m/%d/%y') as date, DATE_FORMAT(datetime, '%r') as time, status 
        FROM appointments WHERE status != 'Denied' ORDER BY datetime DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>".htmlspecialchars($row['name'])."</td>
            <td>".htmlspecialchars($row['email'])."</td>
            <td>".htmlspecialchars($row['date'])."</td>
            <td>".htmlspecialchars($row['time'])."</td>
            <td>".htmlspecialchars($row['status'])."</td>
            <td>
                <button class='confirm-button' data-id='{$row['id']}'>Confirm</button>
                <button class='deny-button' data-id='{$row['id']}'>Deny</button>
            </td>
          </tr>";
}

$conn->close();
?>
