<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != "Manager") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manager Dashboard</title>
</head>
<body style="font-family: Arial, sans-serif; text-align: center; margin-top: 50px; background-color: #f4f4f4;">

    <h2 style="color: #333;">Manager Dashboard</h2>

    <div style="display: inline-block; padding: 20px; border: 1px solid #ddd; border-radius: 5px; box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1); background-color: #fff;">
        <!-- Assign Duty Button -->
        <form action="assign_duty.php" method="GET">
            <button type="submit" style="display: block; width: 250px; padding: 10px; margin: 10px auto; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Assign Duty</button>
        </form>

        <!-- Assigned Security Details Button -->
        <form action="assigned_duties.php" method="GET">
            <button type="submit" style="display: block; width: 250px; padding: 10px; margin: 10px auto; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Assigned Security Details</button>
        </form>

        <!-- Pending Leave & Overduty Requests Button -->
        <form action="pending_requests.php" method="GET">
            <button type="submit" style="display: block; width: 250px; padding: 10px; margin: 10px auto; background-color: #ffc107; color: black; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Pending Leave & Overduty Requests</button>
        </form>

        <!-- Assigned Leave Requests Button -->
        <form action="assigned_leave_requests.php" method="GET">
            <button type="submit" style="display: block; width: 250px; padding: 10px; margin: 10px auto; background-color: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Assigned Leave Requests</button>
        </form>

        <!-- Assigned Overduty Requests Button -->
        <form action="assigned_overduty_requests.php" method="GET">
            <button type="submit" style="display: block; width: 250px; padding: 10px; margin: 10px auto; background-color: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Assigned Overduty Requests</button>
        </form>

        <!-- Update Attendance Button -->
        <form action="update_attendance.php" method="GET">
            <button type="submit" style="display: block; width: 250px; padding: 10px; margin: 10px auto; background-color: #17a2b8; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Update Attendance</button>
        </form>
        

    </div>

    <br><br>
    <a href="logout.php" style="color: red; font-weight: bold; text-decoration: none; font-size: 16px;">Logout</a>

</body>
</html>
