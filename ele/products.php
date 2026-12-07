<?php
/**
 * Products Listing Page
 * Author: ElectroMart Dev
 * Date: 2024-06-09
 * Description: Shows all products, with category and search filters.
 *
 * NOTE: Consider adding pagination if product count grows!
 */
// Include the site header (navigation, logo, etc.)
include 'includes/header.php';
// Connect to the database
include 'includes/db_connect.php';

// Category filter (from GET param)
$cat_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
// Search filter (from GET param)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Get categories for filter dropdown
$cats = $conn->query('SELECT id, name FROM categories ORDER BY name');

// Build the SQL query for products
$sql = 'SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1';
$params = [];
$types = '';
if ($cat_id) {
    $sql .= ' AND p.category_id = ?';
    $params[] = $cat_id;
    $types .= 'i';
}
if ($search) {
    $sql .= ' AND (p.name LIKE ? OR p.description LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'ss';
}
$sql .= ' ORDER BY p.id DESC';
$stmt = $conn->prepare($sql);
if ($params) {
    // Bind parameters if filters are used
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();
?>
<div class="container">
    <h2>All Products</h2>
    <!-- Filter UI -->
    <form method="get" style="display:flex;gap:16px;align-items:center;margin-bottom:24px;">
        <label for="category">Category:</label>
        <select name="category" id="category" style="padding:6px 12px;border-radius:8px;">
            <option value="0">All</option>
            <?php foreach ($cats as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php if($cat_id == $cat['id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <label for="search">Search:</label>
        <input type="text" name="search" id="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search products..." style="padding:6px 12px;border-radius:8px;">
        <button type="submit">Filter</button>
    </form>
    <!-- End Filter UI -->
    <div style="display:flex;flex-wrap:wrap;gap:24px;justify-content:flex-start;">
        <?php while ($row = $products->fetch_assoc()): ?>
        <div class="card" style="width:260px;min-height:340px;display:flex;flex-direction:column;align-items:center;box-shadow:0 8px 32px #6366f1cc;">
            <?php if ($row['image']): ?>
                <!-- Product image -->
                <img src="assets/images/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" style="width:100%;height:160px;object-fit:cover;border-radius:10px 10px 0 0;box-shadow:0 4px 16px #6366f1aa;">
            <?php endif; ?>
            <!-- Product name -->
            <h3 style="margin:10px 0 4px 0;"> <?php echo htmlspecialchars($row['name']); ?> </h3>
            <!-- Product price -->
            <div style="color:#6366f1;font-weight:700;font-size:1.2em;">₹<?php echo number_format($row['price'],2); ?></div>
            <!-- Product category -->
            <div style="color:#888;font-size:0.95em;">Category: <?php echo htmlspecialchars($row['category'] ?? '') ?: 'Uncategorized'; ?></div>
            <!-- Link to product detail page -->
            <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="btn" style="margin-top:auto;">View</a>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php 
// Include the site footer (copyright, links, etc.)
include 'includes/footer.php'; 
// TODO: Add filter UI for categories/search at the top!
?> 