<?php
// Include the header (contains HTML <head>, navigation, etc.)
include 'includes/header.php';
// Include the database connection file
include 'includes/db_connect.php';

// Check if the user is logged in by verifying the session variable
if (!isset($_SESSION['user_id'])) {
    // If not logged in, show a message and stop further execution
    echo '<div class="container card"><h2>Please <a href="login.php">login</a> to view your orders.</h2></div>';
    include 'includes/footer.php';
    exit;
}

// Get the logged-in user's ID from the session
$user_id = $_SESSION['user_id'];
// Fetch all orders for the logged-in user, most recent first
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC");

// Check if a specific order is being viewed (via GET parameter 'view')
$order_id = isset($_GET['view']) ? intval($_GET['view']) : 0;
$order = null; // Will hold the order details if viewing a specific order
$order_items = null; // Will hold the items for the specific order

// If a specific order is being viewed, fetch its details and items
if ($order_id) {
    // Fetch the order details for this user and order ID
    $stmt = $conn->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
    $stmt->bind_param('ii', $order_id, $user_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    // Fetch the items in this order, joining with product names
    $stmt = $conn->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?');
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $order_items = $stmt->get_result();
    $stmt->close();
}

// Handle order cancellation logic
if (isset($_POST['cancel_order']) && isset($_POST['order_id'])) {
    $oid = intval($_POST['order_id']); // Get the order ID to cancel
    // Only allow cancellation if order belongs to user and is within 24 hours
    $stmt = $conn->prepare('SELECT created_at, status FROM orders WHERE id = ? AND user_id = ?');
    $stmt->bind_param('ii', $oid, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
    $stmt->close();
    // Check if order exists and is not already cancelled
    if ($order && $order['status'] !== 'Cancelled') {
        $created = strtotime($order['created_at']); // Order creation time
        // Allow cancellation only within 24 hours (86400 seconds)
        if (time() - $created <= 86400) {
            $stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
            $cancel = 'Cancelled';
            $stmt->bind_param('si', $cancel, $oid);
            $stmt->execute();
            $stmt->close();
        }
    }
}
?>
<div class="container">
    <h2>Your Orders</h2>
    <table class="admin-table order-table">
        <thead>
            <tr>
                <th>ID</th><th>Address</th><th>Status</th><th>Total</th><th>Date</th><th>Time</th><th>View</th><th>Invoice</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $orders->fetch_assoc()): ?>
            <?php 
            // Format the order creation date and time for display
            $date = date('Y-m-d', strtotime($row['created_at'])); 
            $time = date('H:i:s', strtotime($row['created_at'])); 
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['address'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($row['status'] ?? 'Pending'); ?></td>
                <td>₹<?php echo number_format($row['total_amount'],2); ?></td>
                <td class="nowrap"><?php echo $date; ?></td>
                <td class="nowrap"><?php echo $time; ?></td>
                <!-- Link to view order details -->
                <td><a href="orders.php?view=<?php echo $row['id']; ?>" class="order-link">View</a></td>
                <!-- Link to download/view invoice -->
                <td><a href="invoice.php?order_id=<?php echo $row['id']; ?>" target="_blank" class="order-link">Invoice</a>
                <?php
                // Show cancel button if order is not cancelled and within 24 hours
                if ($row['status'] !== 'Cancelled' && (time() - strtotime($row['created_at']) <= 86400)) {
                ?>
                    <!-- Order cancellation form (POST) -->
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="cancel_order" style="background:#f87171;color:#fff;padding:0.3rem 0.8rem;border-radius:6px;font-weight:600;margin-left:8px;">Cancel</button>
                    </form>
                <?php } ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php if ($order_id && $order): ?>
    <!-- Show order details if a specific order is being viewed -->
    <div class="card" style="margin-top:30px;max-width:600px;">
        <h3>Order #<?php echo $order_id; ?> Details</h3>
        <div style="margin-bottom:10px;">
            <strong>Mobile:</strong> <?php echo htmlspecialchars($order['mobile'] ?? ''); ?><br>
            <strong>Address:</strong> <?php echo htmlspecialchars($order['address'] ?? ''); ?><br>
            <strong>City:</strong> <?php echo htmlspecialchars($order['city'] ?? ''); ?><br>
            <strong>State:</strong> <?php echo htmlspecialchars($order['state'] ?? ''); ?><br>
            <strong>Status:</strong> <?php echo htmlspecialchars($order['status'] ?? 'Pending'); ?><br>
        </div>
        <?php if ($order_items && $order_items->num_rows > 0): ?>
        <table class="admin-table order-table">
            <thead>
                <tr>
                    <th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $order_items->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><p>₹<?php echo number_format($item['price'], 2); ?></p></td>
                    <td><p><?php echo $item['quantity']; ?></p></td>
                    <td><p>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No items found for this order.</p>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?> 