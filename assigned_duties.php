<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != "Manager") {
    header("Location: login.php");
    exit();
}

// Fetch assigned duties
$duty_query = "SELECT d.id, u.username, d.location, d.start_time, d.end_time, d.break_time, d.notes 
               FROM duties d 
               INNER JOIN users u ON d.security_id = u.id";
$duty_result = mysqli_query($conn, $duty_query);

// Handle duty updates
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_duty'])) {
    $duty_id = $_POST['duty_id'];
    $location = $_POST['location'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $break_time = $_POST['break_time'];
    $notes = $_POST['notes'];

    $update_query = "UPDATE duties 
                     SET location='$location', start_time='$start_time', end_time='$end_time', 
                         break_time='$break_time', notes='$notes' 
                     WHERE id='$duty_id'";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Duty updated successfully!'); window.location.href='assigned_duties.php';</script>";
    } else {
        echo "Error updating duty: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assigned Duties</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4;">
    <h2 style="text-align: center; color: #333;">Assigned Security Details</h2>
    <table border="1" style="width: 100%; border-collapse: collapse; background: #fff; text-align: center;">
        <tr style="background: #007bff; color: #fff;">
            <th style="padding: 10px;">Security</th>
            <th style="padding: 10px;">Location</th>
            <th style="padding: 10px;">Start Time</th>
            <th style="padding: 10px;">End Time</th>
            <th style="padding: 10px;">Break Time</th>
            <th style="padding: 10px;">Notes</th>
            <th style="padding: 10px;">Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($duty_result)) { ?>
            <tr>
                <form method="POST">
                    <td style="padding: 10px;"><?= htmlspecialchars($row['username']) ?></td>
                    <td><input type="text" name="location" value="<?= htmlspecialchars($row['location']) ?>" style="padding: 5px; width: 100%;"></td>
                    <td><input type="time" name="start_time" value="<?= htmlspecialchars($row['start_time']) ?>" style="padding: 5px; width: 100%;"></td>
                    <td><input type="time" name="end_time" value="<?= htmlspecialchars($row['end_time']) ?>" style="padding: 5px; width: 100%;"></td>
                    <td><input type="time" name="break_time" value="<?= htmlspecialchars($row['break_time']) ?>" style="padding: 5px; width: 100%;"></td>
                    <td><input type="text" name="notes" value="<?= htmlspecialchars($row['notes']) ?>" style="padding: 5px; width: 100%;"></td>
                    <td style="padding: 10px;">
                        <input type="hidden" name="duty_id" value="<?= $row['id'] ?>">
                        <button type="submit" name="update_duty" style="background: #28a745; color: white; padding: 5px 10px; border: none; cursor: pointer;">Update</button>
                    </td>
                </form>
            </tr>
        <?php } ?>
    </table>

    <br>
    <div style="text-align: center;">
        <a href="manager_dashboard.php" style="background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Back to Dashboard</a>
    </div>
</body>
</html>
