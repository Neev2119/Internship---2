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

// Insert default categories if the table is empty (first-time setup)
$check = $conn->query("SELECT COUNT(*) as cnt FROM categories");
$row = $check->fetch_assoc();
if ($row['cnt'] == 0) {
    $default_cats = [
        'Smartphones & Accessories',
        'Laptops & Computers',
        'Audio & Headphones',
        'Smart Home Devices'
    ];
    $stmt = $conn->prepare('INSERT INTO categories (name) VALUES (?)');
    foreach ($default_cats as $cat) {
        $stmt->bind_param('s', $cat);
        $stmt->execute();
    }
    $stmt->close();
}

// Add category logic
$cat_msg = '';
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    if ($name) {
        $stmt = $conn->prepare('INSERT INTO categories (name) VALUES (?)');
        $stmt->bind_param('s', $name);
        if ($stmt->execute()) $cat_msg = 'Category added!';
        else $cat_msg = 'Error adding category.';
        $stmt->close();
    }
}
// Delete category logic
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    // Redirect to avoid accidental resubmission
    header('Location: categories.php');
    exit;
}
// Edit category logic
$edit_msg = '';
if (isset($_POST['edit_category'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $stmt = $conn->prepare('UPDATE categories SET name=? WHERE id=?');
    $stmt->bind_param('si', $name, $id);
    if ($stmt->execute()) $edit_msg = 'Category updated!';
    else $edit_msg = 'Error updating category.';
    $stmt->close();
}
// Fetch all categories for display
$cats = $conn->query('SELECT * FROM categories ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories</title>
    <!-- Link to main stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Manage Categories</h2>
        <a href="dashboard.php" style="color:#fff;font-weight:600;text-decoration:underline;">&larr; Back to Dashboard</a>
    </div>
    <hr>
    <!-- Show message if a category was added -->
    <?php if ($cat_msg) echo '<div style="color:green;margin-bottom:1rem;">'.$cat_msg.'</div>'; ?>
    <h3>Add New Category</h3>
    <!-- Add Category Form -->
    <form method="post" action="categories.php" class="card" style="max-width:400px;">
        <input type="text" name="name" placeholder="Category Name" required>
        <button type="submit" name="add_category">Add Category</button>
    </form>
    <hr>
    <h3>All Categories</h3>
    <!-- Categories Table -->
    <table style="width:100%;background:#fff;box-shadow:0 2px 8px #6366f122;">
        <tr style="background:#6366f1;color:#fff;">
            <th style="padding: 1rem;background: linear-gradient(90deg, #6366f1 0%, #2563eb 100%);">ID</th>
            <th style="background: linear-gradient(90deg, #6366f1 0%, #2563eb 100%);">Name</th>
            <th style="background: linear-gradient(90deg, #6366f1 0%, #2563eb 100%);">Actions</th>
        </tr>
        <?php while ($row = $cats->fetch_assoc()): ?>
        <tr class="card" style="box-shadow:none;">
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td>
                <!-- Edit Button (shows inline edit form) -->
                <button type="button" class="action-btn edit edit-btn" data-id="<?php echo $row['id']; ?>">Edit</button>
                <!-- Delete Button -->
                <a href="categories.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this category?');" class="action-btn delete" style="background:red;color:#fff;padding:0.5rem 1rem;border-radius:6px;text-decoration:none;">Delete</a>
            </td>
        </tr>
        <!-- Inline Edit Form Row (hidden by default, shown by JS) -->
        <tr class="edit-row" id="edit-row-<?php echo $row['id']; ?>" style="display:none;">
            <td colspan="3">
                <form method="post" action="categories.php" class="edit-form">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                    <button type="submit" name="edit_category" class="action-btn edit">Update</button>
                    <button type="button" class="action-btn cancel-edit" style="background:grey;">Cancel</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <!-- Show message if a category was edited -->
    <?php if ($edit_msg) echo '<div style="color:green;">'.$edit_msg.'</div>'; ?>
</div>
<!-- jQuery for inline edit functionality -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
</body>
</html> 