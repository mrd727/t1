<?php
// db.php
$servername = "localhost";
$username = "root";
$password = ""; // XAMPP default password is empty
$dbname = "ar_photography";

// Connection එක හදමු
$conn = new mysqli($servername, $username, $password, $dbname);

// Connection එක චෙක් කරමු
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>