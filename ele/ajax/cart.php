<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$action = $_POST['action'] ?? '';
$product_id = intval($_POST['product_id'] ?? 0);
$quantity = intval($_POST['quantity'] ?? 1);

if ($action === 'add' && $product_id > 0 && $quantity > 0) {
    // Get product info
    $stmt = $conn->prepare('SELECT name, stock FROM products WHERE id = ?');
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $stmt->bind_result($name, $stock);
    if ($stmt->fetch()) {
        if ($quantity > $stock) $quantity = $stock;
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
            if ($_SESSION['cart'][$product_id] > $stock) $_SESSION['cart'][$product_id] = $stock;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        echo "$name added to cart!";
    } else {
        echo "Product not found.";
    }
    $stmt->close();
    exit;
}

if ($action === 'update' && $product_id > 0) {
    $stmt = $conn->prepare('SELECT stock FROM products WHERE id = ?');
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $stmt->bind_result($stock);
    if ($stmt->fetch()) {
        if ($quantity > $stock) $quantity = $stock;
        if ($quantity < 1) $quantity = 1;
        $_SESSION['cart'][$product_id] = $quantity;
        echo 'updated';
    }
    $stmt->close();
    exit;
}

if ($action === 'remove' && $product_id > 0) {
    unset($_SESSION['cart'][$product_id]);
    echo 'removed';
    exit;
}

// For debugging
// print_r($_SESSION['cart']); 