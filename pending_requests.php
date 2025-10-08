<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != "Manager") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = $_POST['request_id'];
    $status = isset($_POST['approve']) ? "approved" : "declined";
    $justification = isset($_POST['justification']) ? trim($_POST['justification']) : NULL;

    // Update leave request status with justification
    $update_query = "UPDATE leave_requests SET status='$status', justification=? WHERE id='$request_id'";
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "s", $justification);
    mysqli_stmt_execute($stmt);
}

// Fetch all pending leave requests
$requests_query = "SELECT lr.id, u.username, lr.leave_type, lr.start_date, lr.end_date, lr.proof, lr.status 
                   FROM leave_requests lr 
                   INNER JOIN users u ON lr.security_id = u.id 
                   WHERE lr.status = 'pending'";
$requests_result = mysqli_query($conn, $requests_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pending Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            margin-top: 50px;
        }
        h2 {
            color: #333;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        td a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        textarea {
            width: 90%;
            height: 50px;
            margin-top: 5px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 8px 12px;
            margin: 5px;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 4px;
        }
        button[name="approve"] {
            background-color: #28a745;
        }
        button[name="decline"] {
            background-color: #dc3545;
        }
        a {
            display: inline-block;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h2>Pending Leave & Overduty Requests</h2>
    <table>
        <tr>
            <th>Security</th>
            <th>Leave Type</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Proof</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($requests_result)) { ?>
            <tr>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= ucfirst(str_replace('_', ' ', $row['leave_type'])) ?></td>
                <td><?= htmlspecialchars($row['start_date'] ?: 'N/A') ?></td>
                <td><?= htmlspecialchars($row['end_date'] ?: 'N/A') ?></td>
                <td>
                    <?php if ($row['proof']) { ?>
                        <a href="<?= htmlspecialchars($row['proof']) ?>" target="_blank">View Proof</a>
                    <?php } else { echo 'N/A'; } ?>
                </td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="request_id" value="<?= htmlspecialchars($row['id']) ?>">
                        <textarea name="justification" placeholder="Enter justification" required></textarea><br>
                        <button type="submit" name="approve">Approve</button>
                        <button type="submit" name="decline">Decline</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <br>
    <a href="manager_dashboard.php">Back to Dashboard</a>
</body>
</html>
