<?php
$conn = new mysqli("localhost", "root", "", "hostel_db");

$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
</head>
<body>
    <h2>Registered Students</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Name</th>
            <th>USN</th>
            <th>Course</th>
            <th>Year</th>
            <th>Semester</th>
            <th>Gender</th>
            <th>Contact</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['usn'] ?></td>
            <td><?= $row['course'] ?></td>
            <td><?= $row['year'] ?></td>
            <td><?= $row['semester'] ?></td>
            <td><?= $row['gender'] ?></td>
            <td><?= $row['contact'] ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
