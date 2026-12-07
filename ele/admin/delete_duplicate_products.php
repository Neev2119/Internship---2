<?php
// Run this script ONCE to remove duplicate products by name, keeping only the lowest id for each name.
include '../includes/db_connect.php';

$sql = "DELETE p1 FROM products p1
INNER JOIN products p2 
WHERE p1.id > p2.id AND p1.name = p2.name";

if ($conn->query($sql) === TRUE) {
    echo "Duplicate products removed!";
} else {
    echo "Error: " . $conn->error;
} 