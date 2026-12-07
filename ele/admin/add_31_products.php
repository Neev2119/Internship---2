<?php
// Run this script ONCE to add 31 more sample products.
include '../includes/db_connect.php';

$products = [
    [ 'name' => 'Google Pixel 8', 'description' => 'Latest Google flagship with Tensor chip.', 'price' => 62000, 'stock' => 18, 'category_id' => 1, 'image' => '22.jpg'],
    [ 'name' => 'Motorola Edge 40', 'description' => 'Curved display, 5G, and fast charging.', 'price' => 32000, 'stock' => 25, 'category_id' => 1, 'image' => '23.jpg'],
    [ 'name' => 'Vivo X100 Pro', 'description' => 'Pro camera system and AMOLED display.', 'price' => 54000, 'stock' => 20, 'category_id' => 1, 'image' => '24.jpg'],
    [ 'name' => 'Oppo Reno 11', 'description' => 'Sleek design, fast charging, 5G.', 'price' => 38000, 'stock' => 22, 'category_id' => 1, 'image' => '25.jpg'],
    [ 'name' => 'Nothing Phone 2', 'description' => 'Unique transparent design, clean OS.', 'price' => 39999, 'stock' => 15, 'category_id' => 1, 'image' => '26.jpg'],
    [ 'name' => 'Asus Zenfone 10', 'description' => 'Compact flagship with Snapdragon 8.', 'price' => 48000, 'stock' => 10, 'category_id' => 1, 'image' => '27.jpg'],
    [ 'name' => 'Realme GT Neo 5', 'description' => '144Hz display, 240W charging.', 'price' => 34000, 'stock' => 19, 'category_id' => 1, 'image' => '28.jpg'],
    [ 'name' => 'HP Envy 15', 'description' => 'Powerful laptop for creators.', 'price' => 87000, 'stock' => 8, 'category_id' => 2, 'image' => '29.jpg'],
    [ 'name' => 'Acer Swift 5', 'description' => 'Lightweight ultrabook, long battery.', 'price' => 69000, 'stock' => 12, 'category_id' => 2, 'image' => '30.jpg'],
    [ 'name' => 'MSI Modern 14', 'description' => 'Affordable laptop for students.', 'price' => 42000, 'stock' => 20, 'category_id' => 2, 'image' => '31.jpg'],
    [ 'name' => 'Lenovo Legion 5', 'description' => 'Gaming laptop with RTX 3060.', 'price' => 105000, 'stock' => 7, 'category_id' => 2, 'image' => '32.jpg'],
    [ 'name' => 'Apple Mac Mini M2', 'description' => 'Tiny desktop with Apple Silicon.', 'price' => 75000, 'stock' => 5, 'category_id' => 2, 'image' => '33.jpg'],
    [ 'name' => 'Dell Inspiron 16', 'description' => 'Big screen, slim design.', 'price' => 58000, 'stock' => 11, 'category_id' => 2, 'image' => '34.jpg'],
    [ 'name' => 'Sony WF-1000XM5', 'description' => 'Industry-leading noise cancelling.', 'price' => 24999, 'stock' => 30, 'category_id' => 3, 'image' => '35.jpg'],
    [ 'name' => 'Jabra Elite 7 Pro', 'description' => 'Crystal clear calls, ANC.', 'price' => 18999, 'stock' => 25, 'category_id' => 3, 'image' => '36.jpg'],
    [ 'name' => 'Sennheiser Momentum 4', 'description' => 'Audiophile headphones, 60h battery.', 'price' => 29999, 'stock' => 18, 'category_id' => 3, 'image' => '37.jpg'],
    [ 'name' => 'Anker Soundcore Life Q35', 'description' => 'Affordable ANC headphones.', 'price' => 7999, 'stock' => 40, 'category_id' => 3, 'image' => '38.jpg'],
    [ 'name' => 'Marshall Emberton', 'description' => 'Portable Bluetooth speaker.', 'price' => 11999, 'stock' => 22, 'category_id' => 3, 'image' => '39.jpg'],
    [ 'name' => 'Google Nest Audio', 'description' => 'Smart speaker with Google Assistant.', 'price' => 7999, 'stock' => 28, 'category_id' => 4, 'image' => '40.jpg'],
    [ 'name' => 'Mi Smart LED Bulb', 'description' => '16M colors, app control.', 'price' => 1299, 'stock' => 60, 'category_id' => 4, 'image' => '41.jpg'],
    [ 'name' => 'Wipro Smart Plug', 'description' => 'Wi-Fi plug for appliances.', 'price' => 999, 'stock' => 50, 'category_id' => 4, 'image' => '42.jpg'],
    [ 'name' => 'Amazon Fire TV Stick 4K', 'description' => 'Stream in 4K, Alexa voice remote.', 'price' => 3999, 'stock' => 35, 'category_id' => 4, 'image' => '43.jpg'],
    [ 'name' => 'TP-Link Deco M4', 'description' => 'Mesh Wi-Fi system for home.', 'price' => 8999, 'stock' => 18, 'category_id' => 4, 'image' => '44.jpg'],
    [ 'name' => 'Philips Hue Go', 'description' => 'Portable smart light.', 'price' => 5999, 'stock' => 20, 'category_id' => 4, 'image' => '45.jpg'],
    [ 'name' => 'Samsung Galaxy Tab S9', 'description' => 'Flagship Android tablet.', 'price' => 78000, 'stock' => 9, 'category_id' => 2, 'image' => '46.jpg'],
    [ 'name' => 'Apple iPad Air 5', 'description' => 'M1 chip, 10.9-inch display.', 'price' => 59000, 'stock' => 13, 'category_id' => 2, 'image' => '47.jpg'],
    [ 'name' => 'Boat Stone 1200', 'description' => 'Rugged Bluetooth speaker.', 'price' => 3499, 'stock' => 32, 'category_id' => 3, 'image' => '48.jpg'],
    [ 'name' => 'Echo Flex', 'description' => 'Plug-in smart speaker.', 'price' => 2499, 'stock' => 40, 'category_id' => 4, 'image' => '49.jpg'],
    [ 'name' => 'Redmi Note 13 Pro', 'description' => '108MP camera, AMOLED display.', 'price' => 23999, 'stock' => 27, 'category_id' => 1, 'image' => '50.jpg'],
    [ 'name' => 'OnePlus Pad 2', 'description' => '11.6-inch display, fast charging.', 'price' => 37999, 'stock' => 14, 'category_id' => 2, 'image' => '51.jpg'],
   
];

$stmt = $conn->prepare('INSERT INTO products (name, description, price, stock, category_id, image) VALUES (?, ?, ?, ?, ?, ?)');
foreach ($products as $p) {
    $stmt->bind_param('ssdiis', $p['name'], $p['description'], $p['price'], $p['stock'], $p['category_id'], $p['image']);
    $stmt->execute();
}
$stmt->close();
echo "31 more products added!"; 