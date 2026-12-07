<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
include '../includes/db_connect.php';

// Update order status
if (isset($_POST['update_status']) && isset($_POST['order_id'])) {
    $oid = intval($_POST['order_id']);
    $status = $_POST['status'];
    $stmt = $conn->prepare('UPDATE orders SET status=? WHERE id=?');
    $stmt->bind_param('si', $status, $oid);
    $stmt->execute();
    $stmt->close();
}

// Handle delete order
if (isset($_POST['delete_order']) && isset($_POST['order_id'])) {
    $oid = intval($_POST['order_id']);
    // Delete order items first
    $stmt = $conn->prepare('DELETE FROM order_items WHERE order_id = ?');
    $stmt->bind_param('i', $oid);
    $stmt->execute();
    $stmt->close();
    // Delete order
    $stmt = $conn->prepare('DELETE FROM orders WHERE id = ?');
    $stmt->bind_param('i', $oid);
    $stmt->execute();
    $stmt->close();
    // Redirect to avoid resubmission
    header('Location: orders.php');
    exit;
}

// Get all orders
$orders = $conn->query('SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC');

// View order details
$order = null;
$order_items = null;
$view_id = isset($_GET['view']) ? intval($_GET['view']) : 0;
if ($view_id) {
    $stmt = $conn->prepare('SELECT * FROM orders WHERE id = ?');
    $stmt->bind_param('i', $view_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $stmt = $conn->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?');
    $stmt->bind_param('i', $view_id);
    $stmt->execute();
    $order_items = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Manage Orders</h2>
        <a href="dashboard.php" style="color:#fff;font-weight:600;text-decoration:underline;">&larr; Back to Dashboard</a>
    </div>
    <hr>
    <h3>All Orders</h3>
    <table style="width:100%;background:#fff;border-radius:10px;box-shadow:0 2px 8px #6366f122;">
        <tr style="background:#6366f1;color:#fff;">
            <th style="padding: 1rem;">ID</th><th>User</th><th>Address</th><th>State</th><th>Status</th><th>Total</th><th>Date</th><th>View</th><th>Delete</th><th>Invoice</th>
        </tr>
        <?php while ($row = $orders->fetch_assoc()): ?>
        <tr class="card" style="box-shadow:none;">
            <td style="color:#fff;"><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
            <td><?php echo htmlspecialchars($row['address'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['state'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['status'] ?? 'Pending'); ?></td>
            <td>₹<?php echo number_format($row['total_amount'],2); ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td><a href="orders.php?view=<?php echo $row['id']; ?>">View</a></td>
            <td>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete this order?');">
                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="delete_order" style="background:#f87171;">Delete</button>
                </form>
            </td>
            <td><a href="../invoice.php?order_id=<?php echo $row['id']; ?>" target="_blank" class="order-link">Download</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php if ($view_id && $order): ?>
    <div class="card" style="margin-top:30px;max-width:600px;">
        <h3>Order #<?php echo $view_id; ?> Details</h3>
        <div style="margin-bottom:10px;">
            <strong>Name:</strong> <?php echo htmlspecialchars($order['user_name'] ?? ''); ?><br>
            <strong>Mobile:</strong> <?php echo htmlspecialchars($order['mobile'] ?? ''); ?><br>
            <strong>Address:</strong> <?php echo htmlspecialchars($order['address'] ?? ''); ?><br>
            <strong>City:</strong> <?php echo htmlspecialchars($order['city'] ?? ''); ?><br>
            <strong>State:</strong> <?php echo htmlspecialchars($order['state'] ?? ''); ?><br>
            <strong>Status:</strong> <?php echo htmlspecialchars($order['status'] ?? 'Pending'); ?><br>
            <form method="post" style="margin-top:10px;">
                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                <select name="status">
                    <?php foreach (["Pending","Shipped","Delivered","Cancelled"] as $s): ?>
                        <option value="<?php echo $s; ?>" <?php if(($order['status'] ?? 'Pending')==$s) echo 'selected'; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" name="update_status">Update Status</button>
            </form>
            </div>
        <?php if ($order_items && $order_items->num_rows > 0): ?>
        <table style="width:100%;background:#fff;border-radius:10px;box-shadow:0 2px 8px #6366f122;">
            <tr style="background:#6366f1;color:#fff;">
                <th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th>
            </tr>
            <?php while ($item = $order_items->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>₹<?php echo number_format($item['price'],2); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>₹<?php echo number_format($item['price'] * $item['quantity'],2); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
            <p>No items found for this order.</p>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
</body>
</html> 