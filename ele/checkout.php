<?php
// Include the site header (navigation, logo, etc.)
include 'includes/header.php';
// Connect to the database
include 'includes/db_connect.php';
// session_start(); // Removed, handled in header.php

// Check if the user is logged in; if not, prompt to login or register
if (!isset($_SESSION['user_id'])) {
    echo '<div class="container card"><h2>Please <a href="login.php">login</a> or <a href="register.php">register</a> to checkout.</h2></div>';
    include 'includes/footer.php';
    exit;
}

// Get cart from session (if any)
$cart = $_SESSION['cart'] ?? [];
$products = [];
$total = 0;
if ($cart) {
    // Build a comma-separated list of product IDs
    $ids = implode(',', array_map('intval', array_keys($cart)));
    if ($ids) {
        // Fetch product details for all items in the cart
        $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
        while ($row = $result->fetch_assoc()) {
            $row['quantity'] = $cart[$row['id']]; // Quantity from session
            $row['subtotal'] = $row['quantity'] * $row['price']; // Subtotal for this product
            $products[$row['id']] = $row;
            $total += $row['subtotal']; // Add to total cart value
        }
    }
}

// Initialize shipping info variables
$address = '';
$state = '';
$mobile = '';
$city = '';

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $products) 
{
    // Get shipping info from POST
    $address = trim($_POST['address'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $city = trim($_POST['city'] ?? '');
    // Start transaction for order and order items
    $conn->begin_transaction();
    // Insert order into orders table
    $stmt = $conn->prepare('INSERT INTO orders (user_id, mobile, address, city, state, total_amount) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('issssd', $_SESSION['user_id'], $mobile, $address, $city, $state, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();
    // Insert each item into order_items table
    $stmt = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
    foreach ($products as $p) {
        $stmt->bind_param('iiid', $order_id, $p['id'], $p['quantity'], $p['price']);
        $stmt->execute();
        // Reduce stock for each product
        $conn->query('UPDATE products SET stock = stock - '.intval($p['quantity']).' WHERE id = '.intval($p['id']));
    }
    $stmt->close();
    $conn->commit(); // Commit transaction
    $_SESSION['cart'] = []; // Clear cart
    // Redirect to order confirmation page
    header('Location: order_confirmation.php?id='.$order_id);
    exit;
}
?>
<div class="container">
    <h2>Checkout</h2>
    <?php if (!$products): ?>
        <!-- Show message if cart is empty -->
        <div class="card"><p>Your cart is empty.</p></div>
    <?php else: ?>
    <!-- Checkout form -->
    <form method="post">
        <div class="card">
            <h3>Shipping Information</h3>
            <label>Mobile Number:</label>
            <input type="text" name="mobile" value="<?php echo htmlspecialchars($mobile); ?>" required pattern="[0-9]{10,15}" title="Enter a valid mobile number">
            <label>Address:</label>
            <input type="text" name="address" value="<?php echo htmlspecialchars($address); ?>" required>
            <label>City:</label>
            <input type="text" name="city" value="<?php echo htmlspecialchars($city); ?>" required>
            <label>State:</label>
            <input type="text" name="state" value="<?php echo htmlspecialchars($state); ?>" required>
            <h3>Order Summary</h3>
            <!-- Order summary table -->
            <table style="width:100%;background:#fff;border-radius:10px;box-shadow:0 2px 8px #6366f122;">
                <tr style="background:#6366f1;color:#fff;">
                    <th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th>
                </tr>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p['name']); ?></td>
                    <td>₹<?php echo number_format($p['price'],2); ?></td>
                    <td><?php echo $p['quantity']; ?></td>
                    <td>₹<?php echo number_format($p['subtotal'],2); ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <div style="text-align:right;margin-top:20px;font-size:1.2em;">
                <strong>Total: ₹<?php echo number_format($total,2); ?></strong>
            </div>
            <div style="text-align:right;margin-top:20px;">
                <button type="submit">Confirm Order</button>
            </div>
        </div>
    </form>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?> 