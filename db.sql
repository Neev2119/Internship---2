-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Admin table
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    category_id INT,
    image VARCHAR(255),
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Cart table
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    address VARCHAR(255),
    state VARCHAR(100),
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order Items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Sample user
INSERT INTO users (name, email, password) VALUES ('John Doe', 'john@example.com', '$2y$10$wH8Qw6Qw6Qw6Qw6Qw6Qw6uQw6Qw6Qw6Qw6Qw6Qw6Qw6Qw6Qw6Qw6'); -- password: user123

-- Sample admin
INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$wH8Qw6Qw6Qw6Qw6Qw6Qw6uQw6Qw6Qw6Qw6Qw6Qw6Qw6Qw6Qw6'); -- password: admin123 

-- feedback table
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    feedback TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

--feedbacks
INSERT INTO feedback (name, email, feedback) VALUES
('Alice', 'alice@example.com', 'Great service and fast delivery!'),
('Bob', 'bob@example.com', 'The website is easy to use.'),
('Charlie', '', 'I love the product selection.'),
('Diana', 'diana@example.com', 'Customer support was very helpful.'),
('Eve', '', 'Checkout process was smooth and quick.'),
('Frank', 'frank@example.com', 'Would love to see more laptop options.'),
('Grace', '', 'Received my order in perfect condition.'),
('Heidi', 'heidi@example.com', 'The prices are very competitive.'),
('Ivan', '', 'Had an issue with payment, but it was resolved quickly.'),
('Judy', 'judy@example.com', 'Will definitely shop here again!');
ALTER TABLE feedback
  ADD COLUMN product_name VARCHAR(100) DEFAULT NULL;

UPDATE feedback SET product_name = 'iPhone 14 Pro' WHERE id = 1;
UPDATE feedback SET product_name = 'Samsung Galaxy S23 Ultra' WHERE id = 2;
UPDATE feedback SET product_name = 'MacBook Air M2' WHERE id = 3;
UPDATE feedback SET product_name = 'Sony WH-1000XM5 Headphones' WHERE id = 4;
UPDATE feedback SET product_name = 'Dell XPS 13 Laptop' WHERE id = 5;
UPDATE feedback SET product_name = 'Apple iPad Pro 12.9' WHERE id = 6;
UPDATE feedback SET product_name = 'Bose SoundLink Revolve+' WHERE id = 7;
UPDATE feedback SET product_name = 'HP Envy 6055e Printer' WHERE id = 8;
UPDATE feedback SET product_name = 'Logitech MX Master 3 Mouse' WHERE id = 9;
UPDATE feedback SET product_name = 'OnePlus 11 5G' WHERE id = 10;