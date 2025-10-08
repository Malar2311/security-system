<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != "Manager") {
    header("Location: login.php");
    exit();
}

// Fetch attendance percentage for each security staff
$sql = "SELECT u.username, 
               SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) AS present_days, 
               COUNT(a.id) AS total_days,
               (SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100 AS attendance_percentage
        FROM attendance a
        JOIN users u ON a.user_id = u.id
        GROUP BY a.user_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Summary</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; background-color: #f4f4f4; }
        table { width: 60%; margin: auto; background-color: #fff; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid black; text-align: center; }
        th { background-color: #007bff; color: white; }
    </style>
</head>
<body>

    <h2>Attendance Summary</h2>

    <table border="1">
        <tr>
            <th>Security Name</th>
            <th>Attendance Percentage</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['username']; ?></td>
                <td><?= round($row['attendance_percentage'], 2); ?>%</td>
            </tr>
        <?php endwhile; ?>
    </table>

    <br><br>
    <a href="update_attendance.php">Go Back</a>

</body>
</html>
