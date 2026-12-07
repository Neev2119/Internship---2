<?php
// This script generates a hashed password using PHP's password_hash function.
// Usage: Run this file to get a hashed version of a password for admin or user setup.
// Example: Use the output to store a secure password in the database.

// Print the hashed version of 'admin123' (change the string to hash a different password)
echo password_hash('admin123', PASSWORD_DEFAULT);