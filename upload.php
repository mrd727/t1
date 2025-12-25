<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $price = $_POST['price'];
    
    // File Upload Logic
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["photo"]["name"]);
    
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
        $filename = basename($_FILES["photo"]["name"]);
        $sql = "INSERT INTO photos (title, price, image_path) VALUES ('$title', '$price', '$filename')";
        
        if ($conn->query($sql) === TRUE) {
            $message = "Photo uploaded successfully!";
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        $message = "Sorry, there was an error uploading your file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Photo - AR Photography</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Admin Panel</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="upload.php">Upload Photo</a>
    </nav>
</header>

<div class="container">
    <h2>Upload New Photo</h2>
    
    <?php if($message) echo "<p style='color:green; text-align:center;'>$message</p>"; ?>

    <form action="upload.php" method="post" enctype="multipart/form-data">
        <label>Photo Title:</label>
        <input type="text" name="title" required>

        <label>Price (Rs):</label>
        <input type="number" name="price" step="0.01" required>

        <label>Select Image:</label>
        <input type="file" name="photo" required>

        <button type="submit" class="btn">Upload Photo</button>
    </form>
</div>

</body>
</html>