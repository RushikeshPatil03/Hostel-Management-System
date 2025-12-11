<?php
// Connect to the database
$conn = new mysqli("localhost", "root", "", "hostel_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = $_POST['student_name'];
    $room_number = $_POST['room_number'];
    $complaint_text = $_POST['complaint_text'];

    $stmt = $conn->prepare("INSERT INTO complaints (student_name, room_number, complaint_text) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $student_name, $room_number, $complaint_text);

    if ($stmt->execute()) {
        echo "<script>alert('Complaint submitted successfully!');</script>";
    } else {
        echo "<script>alert('Error submitting complaint.');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Complaint</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }
        form {
            background: white;
            padding: 20px;
            max-width: 400px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<h2 align="center">Hostel Complaint Form</h2>

<form method="POST" action="">
    <label for="student_name">Student Name:</label>
    <input type="text" name="student_name" required>

    <label for="room_number">Room Number:</label>
    <input type="text" name="room_number" required>

    <label for="complaint_text">Complaint:</label>
    <textarea name="complaint_text" rows="5" required></textarea>

    <button type="submit">Submit Complaint</button>
</form>

</body>
</html>
