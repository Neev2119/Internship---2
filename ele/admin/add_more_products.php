<?php
// Run this script ONCE to add 10 more sample products.
include '../includes/db_connect.php';

$products = [
    [
        'name' => 'OnePlus 12R',
        'description' => 'Flagship OnePlus phone with Snapdragon 8 Gen 2.',
        'price' => 42000,
        'stock' => 20,
        'category_id' => 1,
        'image' => 'oneplus_12r.jpg',
    ],
    [
        'name' => 'HP Spectre x360',
        'description' => 'Convertible laptop with touchscreen and stylus.',
        'price' => 110000,
        'stock' => 12,
        'category_id' => 2,
        'image' => 'hp_spectre_x360.jpg',
    ],
    [
        'name' => 'Lenovo ThinkPad X1',
        'description' => 'Business ultrabook with legendary keyboard.',
        'price' => 98000,
        'stock' => 8,
        'category_id' => 2,
        'image' => 'thinkpad_x1.jpg',
    ],
    [
        'name' => 'JBL Flip 6',
        'description' => 'Portable Bluetooth speaker with deep bass.',
        'price' => 9000,
        'stock' => 30,
        'category_id' => 3,
        'image' => 'jbl_flip6.jpg',
    ],
    [
        'name' => 'Bose QuietComfort Earbuds II',
        'description' => 'Premium noise-cancelling earbuds.',
        'price' => 26000,
        'stock' => 18,
        'category_id' => 3,
        'image' => 'bose_qc_earbuds2.jpg',
    ],
    [
        'name' => 'TP-Link Tapo C200',
        'description' => 'Wi-Fi security camera for smart homes.',
        'price' => 2500,
        'stock' => 40,
        'category_id' => 4,
        'image' => 'tapo_c200.jpg',
    ],
    [
        'name' => 'Philips Hue Starter Kit',
        'description' => 'Smart LED bulbs with app control.',
        'price' => 7000,
        'stock' => 25,
        'category_id' => 4,
        'image' => 'hue_starter_kit.jpg',
    ],
    [
        'name' => 'Realme 12 Pro+',
        'description' => 'Mid-range phone with periscope camera.',
        'price' => 29000,
        'stock' => 22,
        'category_id' => 1,
        'image' => 'realme_12proplus.jpg',
    ],
    [
        'name' => 'Asus ROG Zephyrus G14',
        'description' => 'Gaming laptop with Ryzen 9 and RTX 4060.',
        'price' => 145000,
        'stock' => 6,
        'category_id' => 2,
        'image' => 'rog_zephyrus_g14.jpg',
    ],
    [
        'name' => 'Echo Show 8',
        'description' => 'Smart display with Alexa and 8-inch screen.',
        'price' => 10500,
        'stock' => 15,
        'category_id' => 4,
        'image' => 'echo_show8.jpg',
    ],
];

$stmt = $conn->prepare('INSERT INTO products (name, description, price, stock, category_id, image) VALUES (?, ?, ?, ?, ?, ?)');
foreach ($products as $p) {
    $stmt->bind_param('ssdiis', $p['name'], $p['description'], $p['price'], $p['stock'], $p['category_id'], $p['image']);
    $stmt->execute();
}
$stmt->close();
echo "10 more products added!"; 