<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != "Security") {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];  // Assuming user ID is stored in session

$requests_query = "SELECT leave_type, start_date, end_date, proof, status, justification FROM leave_requests WHERE security_id = '$user_id'";
$requests_result = mysqli_query($conn, $requests_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            margin: 50px;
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
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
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
        .status-approved {
            color: green;
            font-weight: bold;
        }
        .status-declined {
            color: red;
            font-weight: bold;
        }
        .status-pending {
            color: black;
            font-weight: bold;
        }
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .back-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <h2>My Leave & Overduty Requests</h2>
    <table>
        <tr>
            <th>Leave Type</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Proof</th>
            <th>Status</th>
            <th>Justification</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($requests_result)) { ?>
            <tr>
                <td><?= ucfirst(str_replace('_', ' ', $row['leave_type'])) ?></td>
                <td><?= htmlspecialchars($row['start_date'] ?: 'N/A') ?></td>
                <td><?= htmlspecialchars($row['end_date'] ?: 'N/A') ?></td>
                <td>
                    <?php if ($row['proof']) { ?>
                        <a href="<?= htmlspecialchars($row['proof']) ?>" target="_blank">View Proof</a>
                    <?php } else { echo 'N/A'; } ?>
                </td>
                <td class="<?= $row['status'] == 'approved' ? 'status-approved' : ($row['status'] == 'declined' ? 'status-declined' : 'status-pending') ?>">
                    <?= ucfirst($row['status']) ?>
                </td>
                <td>
                    <?= ($row['status'] == 'declined' && !empty($row['justification'])) ? htmlspecialchars($row['justification']) : 'N/A'; ?>
                </td>
            </tr>
        <?php } ?>
    </table>

    <br>
    <a href="security_dashboard.php" class="back-btn">Back to Dashboard</a>
</body>
</html>
