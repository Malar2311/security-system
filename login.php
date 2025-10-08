<?php
include 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user details
    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // Verify Password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] == "Manager") {
                header("Location: manager_dashboard.php");
            } elseif ($user['role'] == "Security") {
                header("Location: security_dashboard.php");
            } elseif ($user['role'] == "Administrator") {
                header("Location: admin_dashboard.php");
            }
            exit();
        } else {
            echo "<script>alert('Invalid email or password!');</script>";
        }
    } else {
        echo "<script>alert('User not found! Please sign up.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body style="font-family: Arial, sans-serif; text-align: center; margin-top: 100px;">

    <h2 style="color: #333;">Login</h2>
    
    <form method="POST" style="display: inline-block; padding: 20px; border: 1px solid #ddd; border-radius: 5px; box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1); background-color: #f9f9f9;">
        <label style="font-weight: bold;">Email:</label><br>
        <input type="email" name="email" required style="padding: 8px; width: 250px; margin: 5px; border: 1px solid #ccc; border-radius: 5px;"><br>

        <label style="font-weight: bold;">Password:</label><br>
        <input type="password" name="password" required style="padding: 8px; width: 250px; margin: 5px; border: 1px solid #ccc; border-radius: 5px;"><br>

        <button type="submit" style="background-color: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Login</button>
    </form>
    
    <br><br>
    
    <a href="signup.php" style="color: #007bff; text-decoration: none; font-size: 16px;">Sign Up</a>

</body>
</html>
