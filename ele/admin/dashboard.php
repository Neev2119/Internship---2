<?php
// Start the session to access admin authentication
session_start();
// Check if admin is logged in; if not, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
// Include database connection
include '../includes/db_connect.php';

// Get total number of orders from the database
$orders = $conn->query('SELECT COUNT(*) FROM orders')->fetch_row()[0];
// Get total number of users from the database
$users = $conn->query('SELECT COUNT(*) FROM users')->fetch_row()[0];
// Get total number of products from the database
$products = $conn->query('SELECT COUNT(*) FROM products')->fetch_row()[0];
// Get total revenue (sum of all non-cancelled orders)
$revenue = $conn->query("SELECT IFNULL(SUM(total_amount),0) FROM orders WHERE status != 'Cancelled'")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Link to main stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="color:#18181b;">
<div class="container">
    <h2 style="margin-top:2rem;color:var(--primary);">Admin Dashboard</h2>
    <!-- Display the logged-in admin's username -->
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
    <hr>
    <!-- Navigation links for admin actions -->
    <nav style="margin-bottom: 2.5rem;">
        <a href="products.php">Manage Products</a> |
        <a href="categories.php">Manage Categories</a> |
        <a href="orders.php">View Orders</a> |
        <a href="logout.php" style="background:var(--danger);color:#fff;padding:0.5rem 1.1rem;border-radius:12px;font-weight:600;text-decoration:none;">Logout</a>
    </nav>
    <!-- Dashboard summary cards -->
    <div style="display: flex; gap: 2rem; justify-content: center; margin-bottom: 2rem; flex-wrap: wrap;">
        <!-- Total Orders Card -->
        <div class="card" style="min-width:220px; text-align:center; background:var(--primary-light); color:#fff;">
            <div style="font-size:2.2rem; font-weight:700;"><?php echo $orders; ?></div>
            <div style="font-size:1.1rem; margin-top:0.5rem;">Total Orders</div>
        </div>
        <!-- Total Users Card -->
        <div class="card" style="min-width:220px; text-align:center; background:var(--accent); color:#fff;">
            <div style="font-size:2.2rem; font-weight:700;"><?php echo $users; ?></div>
            <div style="font-size:1.1rem; margin-top:0.5rem;">Total Users</div>
        </div>
        <!-- Total Products Card -->
        <div class="card" style="min-width:220px; text-align:center; background:var(--success); color:#fff;">
            <div style="font-size:2.2rem; font-weight:700;"><?php echo $products; ?></div>
            <div style="font-size:1.1rem; margin-top:0.5rem;">Total Products</div>
        </div>
        <!-- Total Revenue Card -->
        <div class="card" style="min-width:220px; text-align:center; background:var(--info); color:#fff;">
            <div style="font-size:2.2rem; font-weight:700;">₹<?php echo number_format($revenue,2); ?></div>
            <div style="font-size:1.1rem; margin-top:0.5rem;">Total Revenue</div>
        </div>
    </div>
    <hr>
</div>
</body>
</html> 