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
    $usn = $_POST['usn'];
    $amount_paid = $_POST['amount_paid'];
    $payment_date = $_POST['payment_date'];
    $payment_mode = $_POST['payment_mode'];

    $stmt = $conn->prepare("INSERT INTO fees (student_name, usn, amount_paid, payment_date, payment_mode) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $student_name, $usn, $amount_paid, $payment_date, $payment_mode);

    if ($stmt->execute()) {
        echo "<script>alert('Fee recorded successfully!');</script>";
    } else {
        echo "<script>alert('Error recording fee.');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fee Management</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }
        .form-container, .table-container {
            background: white;
            padding: 20px;
            max-width: 600px;
            margin: 20px auto;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #ccc;
            padding: 8px;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
    </style>
</head>
<body>

<h2 align="center">Fee Management</h2>

<div class="form-container">
    <form method="POST" action="">
        <label for="student_name">Student Name:</label>
        <input type="text" name="student_name" required>

        <label for="usn">USN:</label>
        <input type="text" name="usn" required>

        <label for="amount_paid">Amount Paid (in ₹):</label>
        <input type="number" step="0.01" name="amount_paid" required>

        <label for="payment_date">Payment Date:</label>
        <input type="date" name="payment_date" required>

        <label for="payment_mode">Payment Mode:</label>
        <select name="payment_mode" required>
            <option value="">--Select--</option>
            <option value="Cash">Cash</option>
            <option value="Online">Online</option>
            <option value="Bank Transfer">Bank Transfer</option>
            <option value="UPI">UPI</option>
        </select>

        <button type="submit">Submit Fee</button>
    </form>
</div>

<div class="table-container">
    <h3>Fee Records</h3>
    <table>
        <tr>
            <th>Student Name</th>
            <th>USN</th>
            <th>Amount Paid</th>
            <th>Date</th>
            <th>Mode</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM fees ORDER BY payment_date DESC");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['student_name']}</td>
                    <td>{$row['usn']}</td>
                    <td>₹{$row['amount_paid']}</td>
                    <td>{$row['payment_date']}</td>
                    <td>{$row['payment_mode']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
