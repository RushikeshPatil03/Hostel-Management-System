<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "hostel_db";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$room_number = $_POST['room_number'];
$capacity = $_POST['capacity'];

// Insert into database
$sql = "INSERT INTO rooms (room_number, capacity, occupancy) VALUES ('$room_number', $capacity, 0)";

if ($conn->query($sql) === TRUE) {
    echo "Room added successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
