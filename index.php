<?php
include 'db.php';
session_start();

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
}

// Purchase Logic
if (isset($_POST['buy_photo'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $photo_id = $_POST['photo_id'];

    $check = "SELECT * FROM purchases WHERE user_id='$user_id' AND photo_id='$photo_id'";
    $result = $conn->query($check);

    if ($result->num_rows == 0) {
        $insert = "INSERT INTO purchases (user_id, photo_id) VALUES ('$user_id', '$photo_id')";
        if ($conn->query($insert)) {
            echo "<script>alert('Purchased successfully!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AR Photography - Stock Photos</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header>
    <div style="display:flex; align-items:center;">
        <h1><i class="fas fa-camera-retro"></i> AR Photography</h1>
        
        <form action="" method="GET" class="search-form" style="margin-left: 20px; width: 400px;">
            <input type="text" name="search" placeholder="Search for images...">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="admin.php">Admin Panel</a>
            <?php endif; ?>
            <a href="index.php?logout=true" style="color: #da3e38;">Logout</a>
            <span>  Hi, <?php echo $_SESSION['username']; ?></span>
        <?php else: ?>
            <a href="login.php">Log in</a>
            <a href="register.php" class="btn" style="border-radius: 5px; padding: 5px 15px;">Sign up</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">
    <div class="gallery">
        <?php
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $sql = "SELECT * FROM photos WHERE title LIKE '%$search%' ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $photo_id = $row['id'];
                $is_bought = false;

                if (isset($_SESSION['user_id'])) {
                    $user_id = $_SESSION['user_id'];
                    $check_purchase = "SELECT * FROM purchases WHERE user_id='$user_id' AND photo_id='$photo_id'";
                    if ($conn->query($check_purchase)->num_rows > 0) {
                        $is_bought = true;
                    }
                }

                // Start Photo Card
                echo '<div class="photo-card">';
                    echo '<img src="uploads/' . $row["image_path"] . '" alt="' . $row["title"] . '">';
                    
                    // Overlay eka (Mouse eka uda thibbam penna)
                    echo '<div class="overlay">';
                        echo '<div class="photo-info">';
                            echo '<h3>' . $row["title"] . '</h3>';
                            echo '<p>Rs. ' . $row["price"] . '</p>';
                        echo '</div>';

                        // Buttons inside Overlay
                        if ($is_bought) {
                            echo '<a href="uploads/' . $row["image_path"] . '" class="btn btn-download" download><i class="fas fa-download"></i></a>';
                        } else {
                            echo '<form method="post" style="margin:0;">';
                            echo '<input type="hidden" name="photo_id" value="' . $photo_id . '">';
                            echo '<button type="submit" name="buy_photo" class="btn"><i class="fas fa-shopping-cart"></i> Buy</button>';
                            echo '</form>';
                        }
                    echo '</div>'; // End Overlay
                echo '</div>'; // End Photo Card
            }
        } else {
            echo "<p style='text-align:center; width:100%;'>No photos found.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>