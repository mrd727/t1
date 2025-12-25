<?php
include 'db.php';
session_start();

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Image file eka folder eken makanna oni
    $query = "SELECT image_path FROM photos WHERE id = $id";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    
    if ($row) {
        $file_path = "uploads/" . $row['image_path'];
        if (file_exists($file_path)) {
            unlink($file_path); // File eka delete venava
        }
    }

    // 2. Database eken record eka makanna oni
    // Mulimma purchases table eken me photo eka sambandha records makanna oni (Foreign Key nisa)
    $conn->query("DELETE FROM purchases WHERE photo_id = $id");

    // Ita passe photos table eken makanna
    $sql = "DELETE FROM photos WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php"); // Aye Admin panel ekata yanna
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>