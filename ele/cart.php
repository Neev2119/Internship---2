<?php
/**
 * Cart Page
 * Author: ElectroMart Dev
 * Date: 2024-06-09
 * Description: Shows the user's cart, allows quantity updates and removal.
 *
 * NOTE: Consider adding coupon code support!
 */
// Include the site header (navigation, logo, etc.)
include 'includes/header.php';
// Connect to the database
include 'includes/db_connect.php';

// Get cart from session (if any)
$cart = $_SESSION['cart'] ?? [];
$products = [];
$total = 0;
if ($cart) {
    // Build a comma-separated list of product IDs
    $ids = implode(',', array_map('intval', array_keys($cart)));
    // Fetch product details for all items in the cart
    $result = $conn->query("SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $row['quantity'] = $cart[$row['id']]; // Quantity from session
        $row['subtotal'] = $row['quantity'] * $row['price']; // Subtotal for this product
        $products[$row['id']] = $row;
        $total += $row['subtotal']; // Add to total cart value
    }
}
?>
<div class="container">
    <h2>Your Cart</h2>
    <?php if (!$products): ?>
        <!-- Show message if cart is empty -->
        <div class="card"><p>Your cart is empty.</p></div>
    <?php else: ?>
    <table class="cart-table" style="width:100%;background:#232336;border-radius:10px;box-shadow:0 2px 8px #6366f122;">
        <tr style="background:#6366f1;color:#fff;">
            <th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Remove</th>
        </tr>
        <?php foreach ($products as $p): ?>
        <tr class="card" style="box-shadow:none;">
            <td><?php if ($p['image']) echo '<img src="assets/images/'.$p['image'].'" width="60">'; ?></td>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo htmlspecialchars($p['category'] ?? '') ?: 'Uncategorized'; ?></td>
            <td>₹<?php echo number_format($p['price'],2); ?></td>
            <td>
                <!-- Quantity input -->
                <input type="number" min="1" max="<?php echo $p['stock']; ?>" value="<?php echo $p['quantity']; ?>" data-id="<?php echo $p['id']; ?>" class="qty-input" style="width:60px;">
            </td>
            <td>₹<span class="subtotal" id="subtotal-<?php echo $p['id']; ?>"><?php echo number_format($p['subtotal'],2); ?></span></td>
            <td><button class="remove-btn" data-id="<?php echo $p['id']; ?>" style="background:#f87171;">Remove</button></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <div style="text-align:right;margin-top:20px;font-size:1.2em;">
        <strong>Total: ₹<span id="cart-total"><?php echo number_format($total,2); ?></span></strong>
    </div>
    <div style="text-align:right;margin-top:20px;">
        <a href="checkout.php"><button>Proceed to Checkout</button></a>
    </div>
    <script>
    // Handle quantity update and remove actions
    $(function(){
        // When quantity is changed, send AJAX request to update cart
        $('.qty-input').on('change', function(){
            var id = $(this).data('id');
            var qty = $(this).val();
            $.post('ajax/cart.php', {action:'update', product_id:id, quantity:qty}, function(res){
                location.reload(); // Reload page to reflect changes
            });
        });
        // When remove button is clicked, send AJAX request to remove item
        $('.remove-btn').on('click', function(){
            var id = $(this).data('id');
            $.post('ajax/cart.php', {action:'remove', product_id:id}, function(res){
                location.reload(); // Reload page to reflect changes
            });
        });
    });
    // TODO: Show a confirmation dialog before removing an item
    </script>
    <?php endif; ?>
</div>
<?php 
// Include the site footer (copyright, links, etc.)
include 'includes/footer.php'; 
?> 