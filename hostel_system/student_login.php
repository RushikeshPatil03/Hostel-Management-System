<?php
session_start();
$conn = new mysqli("localhost", "root", "", "hostel_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usn = $_POST['usn'];
    $dob = $_POST['dob']; // Already in DDMMYYYY

    $stmt = $conn->prepare("SELECT * FROM students WHERE usn = ? AND dob = ?");
    $stmt->bind_param("ss", $usn, $dob);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['usn'] = $usn;
        header("Location: student_dashboard.php");
        exit();
    } else {
        echo "<script>alert('❌ Invalid USN or DOB.'); window.location.href='student_login.html';</script>";
    }
}
?>
