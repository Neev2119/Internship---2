<?php
// Start session to access user/admin authentication
session_start();
// Only allow access if user or admin is logged in
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
// Include database connection
include 'includes/db_connect.php';
// Get order ID from query parameter
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
// Determine if the current viewer is an admin
$is_admin = isset($_SESSION['admin_id']);
if (!$order_id) {
    echo "Invalid order.";
    exit;
}
// Get order and user info
if ($is_admin) {
    // Admin can view any order
    $stmt = $conn->prepare('SELECT o.*, u.name as user_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?');
    $stmt->bind_param('i', $order_id);
} else {
    // User can only view their own order
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare('SELECT o.*, u.name as user_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?');
    $stmt->bind_param('ii', $order_id, $user_id);
}
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$order) {
    echo "Order not found.";
    exit;
}
// Get order items for this order
$stmt = $conn->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?');
$stmt->bind_param('i', $order_id);
$stmt->execute();
$order_items = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $order_id; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Invoice-specific styles for layout and print */
        .invoice-box { max-width: 800px; margin: 30px auto; padding: 30px; background: #fff; border-radius: 16px; box-shadow: 0 4px 24px 0 #6366f122; color: var(--bg-primary); }
        .invoice-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .invoice-title { font-size: 2rem; font-weight: 700; color: var(--primary); }
        .invoice-info, .shipping-info { margin-bottom: 1.5rem; }
        .invoice-table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
        .invoice-table th, .invoice-table td { border: 1px solid #e5e7eb; padding: 0.75rem; text-align: left; }
        .invoice-table th { background: var(--primary-light); color: #fff; }
        .invoice-table tfoot td { font-weight: 700; }
        .print-btn, .download-btn { background: var(--primary); color: #fff; padding: 0.7rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; margin-bottom: 1.5rem; margin-right: 1rem; }
        @media print { .print-btn, .download-btn, .pdf-tip { display: none !important; } }
    </style>
    <!-- html2pdf.js for PDF download functionality -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>
<div class="invoice-box" id="invoice-content">
    <div class="invoice-header">
        <div style="display:flex;align-items:center;gap:1rem;">
            <!-- Logo and Invoice title -->
            <div class="invoice-title">INVOICE</div>
        </div>
        <div>Order #<?php echo $order_id; ?><br>Date: <?php echo date('d M Y', strtotime($order['created_at'])); ?></div>
    </div>
    <div class="invoice-info">
        <strong>Billed To:</strong><br>
        <?php echo htmlspecialchars($order['user_name']); ?><br>
        <?php echo htmlspecialchars($order['email']); ?>
    </div>
    <div class="shipping-info">
        <strong>Shipping Info:</strong><br>
        Name: <?php echo htmlspecialchars($order['user_name']); ?><br>
        Mobile: <?php echo htmlspecialchars($order['mobile'] ?? ''); ?><br>
        Address: <?php echo htmlspecialchars($order['address'] ?? ''); ?><br>
        City: <?php echo htmlspecialchars($order['city'] ?? ''); ?><br>
        State: <?php echo htmlspecialchars($order['state'] ?? ''); ?><br>
    </div>
    <!-- Order items table -->
    <table class="invoice-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $total = 0; while ($item = $order_items->fetch_assoc()): $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>₹<?php echo number_format($item['price'],2); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>₹<?php echo number_format($subtotal,2); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right;">Subtotal:</td>
                <td>₹<?php echo number_format($total,2); ?></td>
            </tr>
            <tr>
                <td colspan="3" style="text-align:right;">Grand Total:</td>
                <td>₹<?php echo number_format($total,2); ?></td>
            </tr>
        </tfoot>
    </table>
    <!-- Print and Download buttons -->
    <button class="print-btn" onclick="window.print()">Print Invoice</button>
    <button class="download-btn" onclick="downloadPDF()">Download PDF</button>
    <div class="pdf-tip" style="font-size:0.95rem;color:#888;margin-top:0.5rem;">You can print or download this invoice as PDF.</div>
    <script>
    // Download invoice as PDF using html2pdf.js
    function downloadPDF() {
        var element = document.getElementById('invoice-content');
        var opt = {
            margin:       0.2,
            filename:     'invoice_<?php echo $order_id; ?>.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2 },
            jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
        };
        html2pdf().set(opt).from(element).save();
    }
    </script>
</div>
</body>
</html> 