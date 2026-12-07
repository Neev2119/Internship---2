<?php
/**
 * Homepage
 * Author: ElectroMart Dev
 * Date: 2024-06-09
 * Description: Displays featured products and a welcome message.
 *
 * NOTE: Update the featured products logic if we want to highlight specific items!
 */
// Include the site header (navigation, logo, etc.)
include 'includes/header.php';
// Connect to the database
include 'includes/db_connect.php';
// Fetch up to 4 random products for the featured section
$featured = $conn->query('SELECT * FROM products ORDER BY RAND() LIMIT 4');
?>
<div class="container">
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="alert alert-info" style="margin-bottom:1.5rem;">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</div>
    <?php endif; ?>
    <h1>Welcome to the Online Electronic Store</h1>
    <div id="featured-products" style="display:flex;flex-wrap:wrap;gap:24px;justify-content:flex-start;">
        <?php while($row = $featured->fetch_assoc()): ?>
        <div class="card" style="width:260px;min-height:340px;display:flex;flex-direction:column;align-items:center;box-shadow:0 8px 32px #6366f1cc;">
            <?php if ($row['image']): ?>
                <!-- Product image -->
                <img src="assets/images/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" style="width:100%;height:160px;object-fit:cover;border-radius:10px 10px 0 0;box-shadow:0 4px 16px #6366f1aa;">
            <?php endif; ?>
            <!-- Product name -->
            <h3 style="margin:10px 0 4px 0;"> <?php echo htmlspecialchars($row['name']); ?> </h3>
            <!-- Product price -->
            <div style="color:#6366f1;font-weight:700;font-size:1.2em;">
                ₹<?php echo number_format($row['price'],2); ?>
            </div>
            <!-- Link to product detail page -->
            <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="btn" style="margin-top:auto;">View</a>
        </div>
        <?php endwhile; ?>
    </div>
    <div style="text-align:center;margin-top:30px;">
        <a href="products.php"><button>See Other Products</button></a>
    </div>
</div>
<?php
// Include the site footer (copyright, links, etc.)
include 'includes/footer.php';
// TODO: Add a carousel for featured products in the future!
?> 