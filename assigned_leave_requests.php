<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != "Manager") {
    header("Location: login.php");
    exit();
}

// Fetch only sick_leave and normal_leave requests
$query = "SELECT id, security_id, leave_type, start_date, end_date, proof, status, justification 
          FROM leave_requests 
          WHERE leave_type IN ('sick_leave', 'normal_leave')";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assigned Leave Requests</title>
</head>
<body style="font-family: Arial, sans-serif; text-align: center; margin-top: 50px; background-color: #f4f4f4;">

    <h2 style="color: #333;">Assigned Leave Requests</h2>

    <table border="1" style="width: 80%; margin: 20px auto; border-collapse: collapse; background-color: #fff; box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);">
        <tr style="background-color: #007bff; color: white;">
            <th>ID</th>
            <th>Security ID</th>
            <th>Leave Type</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Proof</th>
            <th>Status</th>
            <th>Justification</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['security_id']; ?></td>
                <td><?php echo $row['leave_type']; ?></td>
                <td><?php echo $row['start_date']; ?></td>
                <td><?php echo $row['end_date']; ?></td>
                <td>
                    <?php 
                    if (!empty($row['proof'])) {
                        echo "<a href='" . $row['proof'] . "' target='_blank'>View</a>";
                    } else {
                        echo "No Proof";
                    }
                    ?>
                </td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['justification'] ? $row['justification'] : "N/A"; ?></td>
            </tr>
        <?php } ?>
    </table>

    <br>
    <a href="manager_dashboard.php" style="display: inline-block; padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px;">Back to Dashboard</a>

</body>
</html>
