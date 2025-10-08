<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != "Security") {
    header("Location: login.php");
    exit();
}

$security_id = $_SESSION['user_id'];
$duty_query = "SELECT location, start_time, end_time, break_time, notes FROM duties WHERE security_id='$security_id'";
$duty_result = mysqli_query($conn, $duty_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Duty Schedule</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; text-align: center;">
    <h2 style="color: #333;">My Duty Schedule</h2>
    <table border="1" style="width: 80%; margin: 0 auto; border-collapse: collapse; background: #fff;">
        <tr style="background: #007bff; color: white;">
            <th style="padding: 10px;">Location</th>
            <th style="padding: 10px;">Start Time</th>
            <th style="padding: 10px;">End Time</th>
            <th style="padding: 10px;">Break Time</th>
            <th style="padding: 10px;">Notes</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($duty_result)) { ?>
            <tr style="text-align: center;">
                <td style="padding: 10px;"><?= htmlspecialchars($row['location']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($row['start_time']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($row['end_time']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($row['break_time']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($row['notes']) ?></td>
            </tr>
        <?php } ?>
    </table>

    <br>
    <button onclick="location.href='security_dashboard.php'" 
        style="background: #28a745; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px;">
        Back to Dashboard
    </button>
</body>
</html>
