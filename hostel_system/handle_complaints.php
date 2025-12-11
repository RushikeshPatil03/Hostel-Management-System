<?php
$conn = new mysqli("localhost", "root", "", "hostel_db");

if (isset($_POST['mark_solved'])) {
    $id = intval($_POST['id']); // sanitize input
    $conn->query("UPDATE complaints SET status='Solved' WHERE id=$id");
    // Optional: redirect to avoid form resubmission
    header("Location: handle_complaints.php");
    exit;
}

$complaints = $conn->query("SELECT * FROM complaints ORDER BY date_submitted DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Handle Complaints</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: auto; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background-color: #f4f4f4; }
        form { margin: 0; }
        button { padding: 6px 12px; background-color: #28a745; border: none; color: white; cursor: pointer; border-radius: 4px; }
        button:hover { background-color: #218838; }
        .status-pending { color: orange; font-weight: bold; }
        .status-solved { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">📋 Complaints Received</h2>
    <table>
        <tr>
            <th>USN</th>
            <th>Complaint</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $complaints->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['usn']) ?></td>
                <td><?= htmlspecialchars($row['complaint_text']) ?></td>
                <td><?= htmlspecialchars($row['date_submitted']) ?></td>
                <td class="status-<?= strtolower($row['status']) ?>">
                    <?= htmlspecialchars($row['status']) ?>
                </td>
                <td>
                    <?php if ($row['status'] !== 'Solved') { ?>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" name="mark_solved">Mark as Solved</button>
                    </form>
                    <?php } else { echo "✔️"; } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
