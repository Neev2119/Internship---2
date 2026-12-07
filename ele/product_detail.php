<?php
/**
 * Product Detail Page
 * Author: ElectroMart Dev
 * Date: 2024-06-09
 * Description: Shows details for a single product, with add-to-cart functionality.
 *
 * NOTE: Consider adding product reviews in the future!
 */
// Include the site header (navigation, logo, etc.)
include 'includes/header.php';
// Connect to the database
include 'includes/db_connect.php';

// Get product ID from query string
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
// Prepare and execute query to fetch product details
$stmt = $conn->prepare('SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
?>
<div class="container">
<?php if (!$product): ?>
    <div class="card"><h2>Product not found.</h2></div>
<?php else: ?>
    <div class="card" style="max-width:600px;margin:auto;display:flex;gap:32px;align-items:flex-start;box-shadow:0 8px 32px #6366f1cc;">
        <?php if ($product['image']): ?>
            <!-- Product image -->
            <img src="assets/images/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width:220px;height:220px;object-fit:cover;border-radius:12px;box-shadow:0 4px 16px #6366f1aa;">
        <?php endif; ?>
        <div style="flex:1;">
            <!-- Product name -->
            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
            <!-- Product price -->
            <div style="color:#6366f1;font-weight:700;font-size:1.3em;">₹<?php echo number_format($product['price'],2); ?></div>
            <!-- Product category -->
            <div style="color:#888;font-size:1em;">Category: <?php echo htmlspecialchars($product['category'] ?? '') ?: 'Uncategorized'; ?></div>
            <!-- Product description -->
            <p style="margin:12px 0;"> <?php echo nl2br(htmlspecialchars($product['description'])); ?> </p>
            <div style="margin-bottom:10px;">Stock: <?php echo $product['stock']; ?></div>
            <!-- Add to cart form -->
            <form id="add-to-cart-form" style="display: flex; align-items: center; gap: 10px;">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <label>Quantity:</label>
                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" style="width:60px;">
                <button type="submit">Add to Cart</button>
                <a href="cart.php" class="btn" style="margin-left: 10px;">View Cart</a>
            </form>
            <div id="cart-msg" style="margin-top:10px;"></div>
        </div>
    </div>
    <script>
    // Handle add-to-cart AJAX
    $(function(){
        $('#add-to-cart-form').on('submit', function(e)
        {
            e.preventDefault();
            $.post('ajax/cart.php', $(this).serialize()+'&action=add', function(data){
                $('#cart-msg').html('<span style="color:green;">'+data+'</span>');
            });
        });
    });
    // TODO: Show error if out of stock
    </script>
<?php endif; ?>
</div>
<?php 
// Include the site footer (copyright, links, etc.)
include 'includes/footer.php'; 
?> 