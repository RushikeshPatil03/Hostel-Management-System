<?php
$conn = new mysqli("localhost", "root", "", "hostel_db");

$result = $conn->query("SELECT * FROM rooms");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Rooms</title>
</head>
<body>
    <h2>Available Rooms</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Room Number</th>
            <th>Capacity</th>
            <th>Occupancy</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['room_number'] ?></td>
            <td><?= $row['capacity'] ?></td>
            <td><?= $row['occupancy'] ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
