<?php
$conn = new mysqli("localhost", "root", "", "hostel_db");

$usn = $_POST['usn'];
$room_number = $_POST['room_number'];
$date = date('Y-m-d');

// Check room availability
$check = $conn->query("SELECT capacity, occupancy FROM rooms WHERE room_number = '$room_number'");
$room = $check->fetch_assoc();

if ($room['occupancy'] < $room['capacity']) {
    // Allot the room
    $conn->query("INSERT INTO room_allotments (usn, room_number, allotment_date) 
                  VALUES ('$usn', '$room_number', '$date')");

    // Update room occupancy
    $conn->query("UPDATE rooms SET occupancy = occupancy + 1 WHERE room_number = '$room_number'");

    echo "✅ Room successfully allotted!";
} else {
    echo "❌ Room is already full.";
}

$conn->close();
?>
