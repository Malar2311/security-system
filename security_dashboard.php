<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != "Security") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Security Dashboard</title>
</head>
<body style="font-family: Arial, sans-serif; text-align: center; margin-top: 50px; background-color: #f4f4f4;">

    <h2 style="color: #333;">Security Dashboard</h2>

    <div style="display: inline-block; padding: 20px; border: 1px solid #ddd; border-radius: 5px; box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1); background-color: #fff;">
        <button onclick="location.href='view_duties.php'" style="display: block; width: 250px; padding: 10px; margin: 10px auto; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">View Duty Schedule</button>

        <button onclick="location.href='apply_leave.php'" style="display: block; width: 250px; padding: 10px; margin: 10px auto; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Apply Leave or Overduty</button>

        <button onclick="location.href='leave_requests.php'" style="display: block; width: 250px; padding: 10px; margin: 10px auto; background-color: #ffc107; color: black; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">My Leave Requests</button>

        <button onclick="location.href='check_attendance.php'" style="display: block; width: 250px; padding: 10px; margin: 10px auto; background-color: #17a2b8; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Check Attendance</button>
    </div>

    <br><br>
    <a href="logout.php" style="color: red; font-weight: bold; text-decoration: none; font-size: 16px;">Logout</a>

</body>
</html>
