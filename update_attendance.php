<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != "Manager") {
    header("Location: login.php");
    exit();
}

// Fetch distinct security staff names
$sql_users = "SELECT DISTINCT u.id, u.username FROM users u 
              JOIN attendance a ON u.id = a.user_id";
$result_users = $conn->query($sql_users);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected_date = $_POST['date'];

    foreach ($_POST['user_id'] as $user_id) {
        $status = $_POST['status'][$user_id];

        // Update or insert attendance for the selected date
        $sql_check = "SELECT id FROM attendance WHERE user_id = ? AND date = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("is", $user_id, $selected_date);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            // Update existing record
            $sql_update = "UPDATE attendance SET status = ? WHERE user_id = ? AND date = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("sis", $status, $user_id, $selected_date);
            $stmt_update->execute();
        } else {
            // Insert new record
            $sql_insert = "INSERT INTO attendance (user_id, date, status) VALUES (?, ?, ?)";
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("iss", $user_id, $selected_date, $status);
            $stmt_insert->execute();
        }
    }

    $_SESSION['message'] = "Attendance updated successfully!";
    header("Location: update_attendance.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Attendance</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; background-color: #f4f4f4; }
        table { width: 60%; margin: auto; background-color: #fff; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid black; text-align: center; }
        th { background-color: #007bff; color: white; }
        button { padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .message { color: green; font-size: 16px; margin-bottom: 10px; }
    </style>
</head>
<body>

    <h2>Update Attendance</h2>

    <?php if(isset($_SESSION['message'])): ?>
        <p class="message"><?= $_SESSION['message']; unset($_SESSION['message']); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="date">Select Date:</label>
        <input type="date" name="date" required>
        <br><br>

        <table>
            <tr>
                <th>Security Name</th>
                <th>Status</th>
            </tr>
            <?php while ($row = $result_users->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['username']; ?></td>
                    <td>
                        <select name="status[<?= $row['id']; ?>]">
                            <option value="Present">Present</option>
                            <option value="Absent">Absent</option>
                        </select>
                        <input type="hidden" name="user_id[]" value="<?= $row['id']; ?>">
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <br>
        <button type="submit">Save Changes</button>
    </form>

    <br><br>
    <a href="updated_attendance.php">View Attendance Summary</a>
    <br><br>
    <a href="manager_dashboard.php">Back to Dashboard</a>

</body>
</html>
