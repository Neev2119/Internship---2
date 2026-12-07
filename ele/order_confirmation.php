<?php
// Include the site header (navigation, logo, etc.)
include 'includes/header.php';
// Connect to the database
include 'includes/db_connect.php';
// session_start(); // Removed, handled in header.php

// Check if the user is logged in; if not, prompt to login
if (!isset($_SESSION['user_id'])) {
    echo '<div class="container card"><h2>Please <a href="login.php">login</a>.</h2></div>';
    include 'includes/footer.php';
    exit;
}

// Get the order ID from the URL parameter
$order_id = intval($_GET['id'] ?? 0);
// Fetch the order details for this user and order ID
$stmt = $conn->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $order_id, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$order) {
    // Show error if order not found or doesn't belong to user
    echo '<div class="container card"><h2>Order not found.</h2></div>';
    include 'includes/footer.php';
    exit;
}
// Fetch all items for this order, joining with product names
$stmt = $conn->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?');
$stmt->bind_param('i', $order_id);
$stmt->execute();
$items = $stmt->get_result();
?>
<div class="container">
    <div class="card" style="max-width:600px;margin:auto;">
        <h2>Order Confirmation</h2>
        <p>Thank you for your purchase! Your order has been placed.</p>
        <h3>Order #<?php echo $order_id; ?></h3>
        <div style="margin-bottom:10px;">
            <strong>Mobile:</strong> <?php echo htmlspecialchars($order['mobile'] ?? ''); ?><br>
            <strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?><br>
            <strong>City:</strong> <?php echo htmlspecialchars($order['city'] ?? ''); ?><br>
            <strong>State:</strong> <?php echo htmlspecialchars($order['state']); ?><br>
            <strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?><br>
        </div>
        <!-- Order items table -->
        <table style="width:100%;background:#fff;border-radius:10px;box-shadow:0 2px 8px #6366f122;">
            <tr style="background:#6366f1;color:#fff;">
                <th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th>
            </tr>
            <?php if ($items->num_rows === 0): ?>
            <tr><td colspan="4" style="text-align:center;color:#f87171;font-weight:bold;">No items found for this order. (Debug: order_items table is empty for this order)</td></tr>
            <?php endif; ?>
            <?php while ($item = $items->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>₹<?php echo number_format($item['price'],2); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>₹<?php echo number_format($item['price'] * $item['quantity'],2); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <div style="text-align:right;margin-top:20px;font-size:1.2em;">
            <strong>Total: ₹<?php echo number_format($order['total_amount'],2); ?></strong>
        </div>
        <div style="text-align:center;margin-top:20px;">
            <a href="products.php"><button>Continue Shopping</button></a>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?> 