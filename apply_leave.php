<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] != "Security") {
    header("Location: login.php");
    exit();
}

$security_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $leave_type = $_POST['leave_type'];
    $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : NULL;
    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : NULL;
    $proof = NULL;

    if (!empty($_FILES["proof"]["name"])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $proof = $target_dir . basename($_FILES["proof"]["name"]);
        move_uploaded_file($_FILES["proof"]["tmp_name"], $proof);
    }

    $query = "INSERT INTO leave_requests (security_id, leave_type, start_date, end_date, proof, status) 
              VALUES ('$security_id', '$leave_type', '$start_date', '$end_date', '$proof', 'pending')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Request submitted successfully!'); window.location='apply_leave.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply Leave or Overduty</title>
    <script>
        function showFields() {
            var leaveType = document.getElementById("leave_type").value;
            document.getElementById("leave_fields").style.display = "none";
            document.getElementById("proof_field").style.display = "none";

            if (leaveType === "sick_leave" || leaveType === "normal_leave") {
                document.getElementById("leave_fields").style.display = "block";
                document.getElementById("proof_field").style.display = "block";
            } else if (leaveType === "overduty") {
                document.getElementById("leave_fields").style.display = "block";
            }
        }
    </script>
</head>
<body style="font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; text-align: center;">
    <h2 style="color: #333;">Apply Leave or Overduty</h2>
    <form method="POST" enctype="multipart/form-data" style="background: #fff; padding: 20px; border-radius: 10px; width: 50%; margin: auto; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
        <label style="font-weight: bold;">Leave Type:</label>
        <select name="leave_type" id="leave_type" onchange="showFields()" required style="padding: 8px; width: 100%; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px;">
            <option value="">Select</option>
            <option value="sick_leave">Sick Leave</option>
            <option value="normal_leave">Normal Leave</option>
            <option value="overduty">Overduty</option>
        </select><br>

        <div id="leave_fields" style="display:none;">
            <label style="font-weight: bold;">Start Date & Time:</label>
            <input type="datetime-local" name="start_date" style="padding: 8px; width: 100%; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px;"><br>
            <label style="font-weight: bold;">End Date & Time:</label>
            <input type="datetime-local" name="end_date" style="padding: 8px; width: 100%; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px;"><br>
        </div>

        <div id="proof_field" style="display:none;">
            <label style="font-weight: bold;">Upload Proof (PDF/Image):</label>
            <input type="file" name="proof" accept=".pdf,.jpg,.png" style="padding: 8px; width: 100%; margin: 10px 0;"><br>
        </div>

        <button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px;">Submit Request</button>
    </form>

    <br>
    <button onclick="location.href='security_dashboard.php'" 
        style="background: #28a745; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px;">
        Back to Dashboard
    </button>
</body>
</html>
