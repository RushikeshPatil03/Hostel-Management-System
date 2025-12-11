<?php
session_start();
if (!isset($_SESSION['usn'])) {
    header("Location: student_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "hostel_db");
$usn = $_SESSION['usn'];
$complaint = $_POST['complaint'];

$conn->query("INSERT INTO complaints (usn, complaint_text, date_submitted) VALUES ('$usn', '$complaint', NOW())");

header("Location: student_dashboard.php");
?>
