<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = 'customer'; // සාමාන්‍යයෙන් හදන හැමෝම Customer කෙනෙක් විදියට ගන්නවා

    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: login.php"); // Register වුනාම Login පිටුවට යවන්න
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - AR Photography</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Register</h1></header>
<div class="container">
    <form method="post">
        <label>Username:</label>
        <input type="text" name="username" required>
        <label>Password:</label>
        <input type="password" name="password" required>
        <button type="submit" class="btn">Register</button>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
</div>
</body>
</html>