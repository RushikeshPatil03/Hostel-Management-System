<?php
// Connect to the database
$conn = new mysqli("localhost", "root", "", "hostel_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data from POST
$name       = $_POST['name'];
$usn        = $_POST['usn'];
$course     = $_POST['course'];
$year       = $_POST['year'];
$semester   = $_POST['semester'];
$gender     = $_POST['gender'];
$contact    = $_POST['contact'];
$dob        = $_POST['dob'];  // Format: DDMMYYYY (varchar)
$fees_paid  = $_POST['fees_paid'];

// Insert into students table
$sql = "INSERT INTO students (name, usn, course, year, semester, gender, contact, dob, fees_paid)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssiiissi", $name, $usn, $course, $year, $semester, $gender, $contact, $dob, $fees_paid);

if ($stmt->execute()) {
    echo "<h2>✅ Student Registered Successfully!</h2>";
    echo "<a href='register_student.html'>Register Another Student</a>";
} else {
    echo "<h2>❌ Error: " . $stmt->error . "</h2>";
}

$stmt->close();
$conn->close();
?>
