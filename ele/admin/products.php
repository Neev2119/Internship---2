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

// Fetch all categories for the category dropdown in forms
$cats = $conn->query('SELECT id, name FROM categories ORDER BY name');
$cat_options = '';
while ($row = $cats->fetch_assoc()) {
    $cat_options .= '<option value="'.$row['id'].'">'.htmlspecialchars($row['name']).'</option>';
}
$cats->data_seek(0); // Reset pointer for later use

// Fetch all products for dropdown and for editing
$products = $conn->query('SELECT * FROM products ORDER BY id DESC');
$product_options = '';
$product_data = [];
while ($row = $products->fetch_assoc()) {
    $product_options .= '<option value="'.$row['id'].'">'.htmlspecialchars($row['name']).'</option>';
    $product_data[$row['id']] = $row;
}

// Get the action from POST (add, update, delete)
$action = $_POST['action'] ?? '';
$msg = '';

// Handle Add Product
if ($action === 'add') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $cat = intval($_POST['category']);
    $img = '';
    // Handle image upload if provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = uniqid('prod_', true) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $img);
    }
    // Insert new product into database
    $stmt = $conn->prepare('INSERT INTO products (name, description, price, stock, category_id, image) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssdiis', $name, $desc, $price, $stock, $cat, $img);
    if ($stmt->execute()) $msg = 'Product added!';
    else $msg = 'Error adding product.';
    $stmt->close();
}
// Handle Update Product
if ($action === 'update') {
    $id = intval($_POST['product_id']);
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $cat = intval($_POST['category']);
    $img = $_POST['old_image'] ?? '';
    // Handle new image upload if provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = uniqid('prod_', true) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $img);
    }
    // Update product in database
    $stmt = $conn->prepare('UPDATE products SET name=?, description=?, price=?, stock=?, category_id=?, image=? WHERE id=?');
    $stmt->bind_param('ssdiisi', $name, $desc, $price, $stock, $cat, $img, $id);
    if ($stmt->execute()) $msg = 'Product updated!';
    else $msg = 'Error updating product.';
    $stmt->close();
}
// Handle Delete Product
if ($action === 'delete') {
    $id = intval($_POST['product_id']);
    $stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) $msg = 'Product deleted!';
    else $msg = 'Error deleting product.';
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <!-- Link to main stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- jQuery for inline edit functionality -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Manage Products</h2>
        <a href="dashboard.php" style="color:#fff;justify-content:space-between;font-weight:600;text-decoration:underline;">&larr; Back to Dashboard</a>
    </div>
    <hr>
    <!-- Show message if any action was performed -->
    <?php if ($msg) echo '<div style="color:green;">'.$msg.'</div>'; ?>
    <h3>Add Product</h3>
    <!-- Add Product Form -->
    <form method="post" enctype="multipart/form-data" style="margin-bottom:30px;">
        <input type="hidden" name="action" value="add">
        <input type="text" name="name" placeholder="Product Name" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="number" name="price" step="0.01" placeholder="Price" required>
        <input type="number" name="stock" placeholder="Stock" required>
        <select name="category" required><option value="">Select Category</option><?php $cats->data_seek(0); while($cat = $cats->fetch_assoc()): ?><option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option><?php endwhile; ?></select>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit">Add Product</button>
    </form>
    <h3>All Products</h3>
    <!-- Products Table -->
    <table class="admin-table products-table">
        <tr>
            <th>S.No.</th><th>ID</th><th>Image</th><th>Name</th><th>Description</th><th>Price</th><th>Stock</th><th>Category</th><th>Action</th>
        </tr>
        <?php 
        // Fetch all products with their category names for display
        $products = $conn->query('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC');
        $sn = 1;
        while ($row = $products->fetch_assoc()): ?>
        <tr class="card" style="box-shadow:none;">
            <td><?php echo $sn++; ?></td>
            <td><?php echo $row['id']; ?></td>
            <td><?php if ($row['image']) echo '<img src="../assets/images/'.$row['image'].'" width="60">'; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td>₹<?php echo number_format($row['price'],2); ?></td>
            <td><?php echo $row['stock']; ?></td>
            <td><?php echo htmlspecialchars($row['category_name'] ?? ''); ?></td>
            <td>
                <!-- Edit Button (shows inline edit form) -->
                <button type="button" class="action-btn edit edit-btn" data-id="<?php echo $row['id']; ?>">Edit</button>
                <!-- Delete Form -->
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" class="action-btn delete">Delete</button>
                </form>
            </td>
        </tr>
        <!-- Inline Edit Form Row (hidden by default, shown by JS) -->
        <tr class="edit-row" id="edit-row-<?php echo $row['id']; ?>" style="display:none;">
            <td colspan="9">
                <form method="post" enctype="multipart/form-data" class="edit-form">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="old_image" value="<?php echo $row['image']; ?>">
                    <label><strong>Name:</strong></label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                    <label><strong>Description:</strong></label>
                    <textarea name="description" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                    <label><strong>Price:</strong></label>
                    <input type="number" name="price" step="0.01" value="<?php echo $row['price']; ?>" required>
                    <label><strong>Stock:</strong></label>
                    <input type="number" name="stock" value="<?php echo $row['stock']; ?>" required>
                    <label><strong>Category:</strong></label>
                    <select name="category" required><?php $cats->data_seek(0); while($cat = $cats->fetch_assoc()): ?><option value="<?php echo $cat['id']; ?>" <?php if($row['category_id']==$cat['id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['name']); ?></option><?php endwhile; ?></select>
                    <label><strong>Current Image:</strong></label>
                    <div><?php echo $row['image'] ? '<img src="../assets/images/'.$row['image'].'" width="60">' : 'None'; ?></div>
                    <label><strong>Image:</strong></label>
                    <input type="file" name="image" accept="image/*">
                    <button type="submit" class="action-btn edit">Update Product</button>
                    <button type="button" class="action-btn cancel-edit">Cancel</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <script>
    // Show/hide edit form inline using jQuery
    $(function(){
        $('.edit-btn').on('click', function(){
            var id = $(this).data('id');
            $('.edit-row').hide();
            $('#edit-row-'+id).show();
        });
        $('.cancel-edit').on('click', function(){
            $(this).closest('.edit-row').hide();
        });
    });
    </script>
</div>
</body>
</html> 