<?php
// Run this script ONCE to add sample products with unique images for each category.
// Place your images in assets/images/ with the exact filenames below before running.
include '../includes/db_connect.php';

$products = [
    // Smartphones & Accessories (category_id = 1)
    [
        'name' => 'iPhone 16',
        'description' => 'Latest Apple iPhone 16 with A18 chip and advanced camera.',
        'price' => 73500,
        'stock' => 25,
        'category_id' => 1,
        'image' => 'iphone16.jpg',
    ],
    [
        'name' => 'Samsung Galaxy S23',
        'description' => 'Flagship Samsung phone with AMOLED display.',
        'price' => 65000,
        'stock' => 30,
        'category_id' => 1,
        'image' => 'galaxy_s23.jpg',
    ],
    // Laptops & Computers (category_id = 2)
    [
        'name' => 'Dell XPS 13',
        'description' => '13-inch ultrabook with Intel i7, 16GB RAM, 512GB SSD.',
        'price' => 95000,
        'stock' => 15,
        'category_id' => 2,
        'image' => 'dell_xps13.jpg',
    ],
    [
        'name' => 'MacBook Air M2',
        'description' => 'Apple MacBook Air with M2 chip, 8GB RAM, 256GB SSD.',
        'price' => 120000,
        'stock' => 10,
        'category_id' => 2,
        'image' => 'macbook_air_m2.jpg',
    ],
    // Audio & Headphones (category_id = 3)
    [
        'name' => 'Sony WH-1000XM5',
        'description' => 'Noise-cancelling wireless headphones.',
        'price' => 25000,
        'stock' => 40,
        'category_id' => 3,
        'image' => 'sony_wh1000xm5.jpg',
    ],
    [
        'name' => 'Apple AirPods Pro',
        'description' => 'Wireless earbuds with active noise cancellation.',
        'price' => 22000,
        'stock' => 50,
        'category_id' => 3,
        'image' => 'airpods_pro.jpg',
    ],
    // Smart Home Devices (category_id = 4)
    [
        'name' => 'Google Nest Hub',
        'description' => 'Smart display for your home.',
        'price' => 9000,
        'stock' => 20,
        'category_id' => 4,
        'image' => 'nest_hub.jpg',
    ],
    [
        'name' => 'Amazon Echo Dot',
        'description' => 'Smart speaker with Alexa.',
        'price' => 4000,
        'stock' => 35,
        'category_id' => 4,
        'image' => 'echo_dot.jpg',
    ],
];

$stmt = $conn->prepare('INSERT INTO products (name, description, price, stock, category_id, image) VALUES (?, ?, ?, ?, ?, ?)');
foreach ($products as $p) {
    $stmt->bind_param('ssdiis', $p['name'], $p['description'], $p['price'], $p['stock'], $p['category_id'], $p['image']);
    $stmt->execute();
}
$stmt->close();
echo "Sample products added!"; 