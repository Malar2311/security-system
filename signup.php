<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    // Validate email format (Should contain only one '@' and at least one '.' after '@')
    if (!preg_match("/^[^@]+@[^@]+\.[^@]+$/", $email)) {
        echo "<script>alert('Invalid email format! Example: example@gmail.com'); window.location.href='signup.php';</script>";
        exit();
    }

    // Check if email already exists
    $check_email = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $check_email);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo "<script>alert('Email already exists! Please use a different email.'); window.location.href='signup.php';</script>";
        exit();
    }
    mysqli_stmt_close($stmt);

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insert user
    $query = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $hashed_password, $role);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Signup successful! Please login.'); window.location.href='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
</head>
<body style="font-family: Arial, sans-serif; text-align: center; margin-top: 100px;">

    <h2 style="color: #333;">Signup</h2>

    <form method="POST" style="display: inline-block; padding: 20px; border: 1px solid #ddd; border-radius: 5px; box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1); background-color: #f9f9f9;">
        <label style="font-weight: bold;">Username:</label><br>
        <input type="text" name="username" required 
               style="padding: 8px; width: 250px; margin: 5px; border: 1px solid #ccc; border-radius: 5px;"><br>

        <label style="font-weight: bold;">Email:</label><br>
        <input type="email" name="email" required 
               pattern="^[^@]+@[^@]+\.[^@]+$" 
               title="Enter a valid email (e.g., example@gmail.com)" 
               style="padding: 8px; width: 250px; margin: 5px; border: 1px solid #ccc; border-radius: 5px;"><br>

        <label style="font-weight: bold;">Password:</label><br>
        <input type="password" name="password" required minlength="6"
               style="padding: 8px; width: 250px; margin: 5px; border: 1px solid #ccc; border-radius: 5px;"><br>

        <label style="font-weight: bold;">Select Role:</label><br>
        <select name="role" required 
                style="padding: 8px; width: 265px; margin: 5px; border: 1px solid #ccc; border-radius: 5px;">
            <option value="Security">Security</option>
            <option value="Manager">Manager</option>
            <option value="Administrator">Administrator</option>
        </select><br>

        <button type="submit" style="background-color: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Sign Up</button>
        
        <a href="login.php" style="text-decoration: none;">
            <button type="button" style="background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">Back to Login</button>
        </a>
    </form>

</body>
</html>
