<?php
$conn = new mysqli("localhost", "root", "", "hostel_db");

// Fetch students (who are not allotted)
$students = $conn->query("SELECT usn, name FROM students WHERE usn NOT IN (SELECT usn FROM room_allotments)");

// Fetch rooms with available capacity
$rooms = $conn->query("SELECT room_number FROM rooms WHERE capacity > occupancy");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Room Allotment</title>
</head>
<body>
    <h2>Allot Room to Student</h2>
    <form action="process_allotment.php" method="POST">
        Student:
        <select name="usn" required>
            <option value="">Select Student</option>
            <?php while ($row = $students->fetch_assoc()) { ?>
                <option value="<?= $row['usn'] ?>"><?= $row['name'] ?> (<?= $row['usn'] ?>)</option>
            <?php } ?>
        </select><br><br>

        Room:
        <select name="room_number" required>
            <option value="">Select Room</option>
            <?php while ($row = $rooms->fetch_assoc()) { ?>
                <option value="<?= $row['room_number'] ?>"><?= $row['room_number'] ?></option>
            <?php } ?>
        </select><br><br>

        <input type="submit" value="Allot Room">
    </form>
</body>
</html>
