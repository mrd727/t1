<?php
include 'db.php';
session_start();

// Admin කෙනෙක්ද කියලා Check කරනවා (Security)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// 1. Stats ගන්න (Counts)
$photo_count = $conn->query("SELECT COUNT(*) as count FROM photos")->fetch_assoc()['count'];
$user_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='customer'")->fetch_assoc()['count'];

// Revenue Calculation (ආදායම)
$income_sql = "SELECT SUM(photos.price) as total FROM purchases JOIN photos ON purchases.photo_id = photos.id";
$total_income = $conn->query($income_sql)->fetch_assoc()['total'];
$total_income = $total_income ? $total_income : 0; // මුකුත් නැත්නම් 0 පෙන්වන්න

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - AR Photography</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="admin-wrapper">
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="upload.php"><i class="fas fa-upload"></i> Upload New Photo</a>
        <a href="index.php"><i class="fas fa-home"></i> View Website</a>
        <a href="index.php?logout=true" style="color:#ff9999;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="admin-content">
        <h1>Dashboard Overview</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Photos</p>
                <h3><?php echo $photo_count; ?></h3>
            </div>
            <div class="stat-card">
                <p>Total Customers</p>
                <h3><?php echo $user_count; ?></h3>
            </div>
            <div class="stat-card">
                <p>Total Revenue (Rs)</p>
                <h3><?php echo number_format($total_income, 2); ?></h3>
            </div>
        </div>

        <h3>Recent Sales</h3>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Photo Title</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sales_sql = "SELECT purchases.purchase_date, users.username, photos.title, photos.price 
                              FROM purchases 
                              JOIN users ON purchases.user_id = users.id 
                              JOIN photos ON purchases.photo_id = photos.id 
                              ORDER BY purchases.purchase_date DESC LIMIT 5";
                $sales = $conn->query($sales_sql);

                if ($sales->num_rows > 0) {
                    while($row = $sales->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['purchase_date'] . "</td>";
                        echo "<td>" . $row['username'] . "</td>";
                        echo "<td>" . $row['title'] . "</td>";
                        echo "<td>Rs. " . $row['price'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No sales yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <br>

        <h3>Manage Photos</h3>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $photos = $conn->query("SELECT * FROM photos ORDER BY id DESC");
                while($row = $photos->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><img src='uploads/" . $row['image_path'] . "' width='50'></td>";
                    echo "<td>" . $row['title'] . "</td>";
                    echo "<td>Rs. " . $row['price'] . "</td>";
                    // Delete Button eka
                    echo "<td><a href='delete_photo.php?id=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Are you sure?\")'>Delete</a></td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>