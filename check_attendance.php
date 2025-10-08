<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "Security") {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];  

// Fetch attendance records
$sql = "SELECT date, status FROM attendance WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch attendance percentage
$sql_percentage = "SELECT 
                      COUNT(*) as total_days, 
                      SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days
                  FROM attendance WHERE user_id = ?";
$stmt_percentage = $conn->prepare($sql_percentage);
$stmt_percentage->bind_param("i", $user_id);
$stmt_percentage->execute();
$result_percentage = $stmt_percentage->get_result();
$row_percentage = $result_percentage->fetch_assoc();

$total_days = $row_percentage['total_days'] ?? 0;
$present_days = $row_percentage['present_days'] ?? 0;
$attendance_percentage = ($total_days > 0) ? round(($present_days / $total_days) * 100, 2) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Attendance</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; background-color: #f4f4f4; }
        table { width: 50%; margin: auto; background-color: #fff; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid black; text-align: center; }
        th { background-color: #007bff; color: white; }
        .percentage { font-size: 18px; font-weight: bold; margin-bottom: 20px; }
        a { display: inline-block; margin-top: 20px; text-decoration: none; color: white; background-color: #007bff; padding: 10px 20px; border-radius: 5px; }
    </style>
</head>
<body>

    <h2>My Attendance</h2>

    <p class="percentage">Attendance Percentage: <?= $attendance_percentage; ?>%</p>

    <table>
        <tr>
            <th>Date</th>
            <th>Status</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['date']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
            </tr>
        <?php } ?>
    </table>

    <br>
    <a href="security_dashboard.php">Back to Dashboard</a>

</body>
</html>
