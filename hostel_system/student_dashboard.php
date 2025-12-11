<?php
session_start();
if (!isset($_SESSION['usn'])) {
    header("Location: student_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "hostel_db");
$usn = $_SESSION['usn'];

$res = $conn->query("SELECT * FROM students WHERE usn='$usn'");
$student = $res->fetch_assoc();

$complaints = $conn->query("SELECT * FROM complaints WHERE usn='$usn' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
</head>
<body>
    <h2>🎓 Welcome, <?= $student['name'] ?> (<?= $usn ?>)</h2>
    <p><strong>Room No:</strong> <?= $student['room_no'] ?></p>
    <p><strong>Fees Paid:</strong> ₹<?= $student['fees_paid'] ?> / ₹<?= $student['total_fees'] ?> 
        (Remaining: ₹<?= $student['total_fees'] - $student['fees_paid'] ?>)</p>

    <h3>📝 Raise a Complaint</h3>
    <form method="POST" action="submit_complaint.php">
        <textarea name="complaint" rows="4" cols="50" placeholder="Enter your issue..." required></textarea><br><br>
        <input type="submit" value="Submit Complaint">
    </form>

    <h3>📋 Complaint Status</h3>
    <table border="1" cellpadding="5">
        <tr><th>Complaint</th><th>Date</th><th>Status</th></tr>
        <?php while ($row = $complaints->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['complaint_text'] ?></td>
                <td><?= $row['date_submitted'] ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
        <?php } ?>
    </table>

    <p><a href="logout.php">🚪 Logout</a></p>
</body>
</html>
