<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != "Manager") {
    header("Location: login.php");
    exit();
}

// Fetch security guards
$security_query = "SELECT id, username FROM users WHERE role='Security'";
$security_result = mysqli_query($conn, $security_query);

// Handle duty assignment
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['assign_duty'])) {
    $security_id = $_POST['security_id'];
    $location = $_POST['location'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $break_time = $_POST['break_time'];
    $notes = $_POST['notes'];

    $check_query = "SELECT * FROM duties 
                    WHERE security_id='$security_id' 
                    AND ('$start_time' BETWEEN start_time AND end_time 
                         OR '$end_time' BETWEEN start_time AND end_time)";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Security is already assigned duty at this time!');</script>";
    } else {
        $assign_query = "INSERT INTO duties (security_id, location, start_time, end_time, break_time, notes) 
                         VALUES ('$security_id', '$location', '$start_time', '$end_time', '$break_time', '$notes')";
        if (mysqli_query($conn, $assign_query)) {
            echo "<script>alert('Duty assigned successfully!'); window.location.href='assign_duty.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assign Duty</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">

    <h2 style="text-align: center; color: #333;">Assign Duty</h2>

    <form method="POST" style="max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <label style="font-weight: bold;">Select Security Person:</label>
        <select name="security_id" required style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px;">
            <?php while ($row = mysqli_fetch_assoc($security_result)) { ?>
                <option value="<?= htmlspecialchars($row['id']) ?>"><?= htmlspecialchars($row['username']) ?></option>
            <?php } ?>
        </select><br>

        <label style="font-weight: bold;">Location:</label>
        <input type="text" name="location" required style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px;"><br>

        <label style="font-weight: bold;">Start Time:</label>
        <input type="time" name="start_time" required style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px;"><br>

        <label style="font-weight: bold;">End Time:</label>
        <input type="time" name="end_time" required style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px;"><br>

        <label style="font-weight: bold;">Break Time:</label>
        <input type="time" name="break_time" required style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px;"><br>

        <label style="font-weight: bold;">Special Notes:</label>
        <textarea name="notes" style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px;"></textarea><br>

        <button type="submit" name="assign_duty" style="background-color: #007bff; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; width: 100%;">Assign Duty</button>
    </form>

    <br>
    <a href="manager_dashboard.php" style="display: block; text-align: center; color: #007bff; text-decoration: none;">Back to Dashboard</a>

</body>
</html>
