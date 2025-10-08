<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != "Administrator") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
    <h2>Welcome, <?= htmlspecialchars($_SESSION['user']) ?> (Administrator)</h2>
    <p>This is the Admin dashboard.</p>
    <a href="logout.php">Logout</a>
</body>
</html>
