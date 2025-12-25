<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        // Session එකට Data දාගන්නවා
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header("Location: index.php"); // Log වුන ගමන් Home page එකට යන්න
    } else {
        echo "<p style='color:red;text-align:center;'>Invalid Username or Password</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - AR Photography</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Login</h1></header>
<div class="container">
    <form method="post">
        <label>Username:</label>
        <input type="text" name="username" required>
        <label>Password:</label>
        <input type="password" name="password" required>
        <button type="submit" class="btn">Login</button>
        <p>No account? <a href="register.php">Register here</a></p>
    </form>
</div>
</body>
</html>