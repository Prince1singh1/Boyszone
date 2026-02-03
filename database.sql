-- BoysZone Database Schema

-- CREATE DATABASE IF NOT EXISTS boyszone;
-- USE boyszone;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category ENUM('Men', 'Kids') NOT NULL,
    size VARCHAR(50),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled', 'Paid', 'Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Order Items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    size VARCHAR(50),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Initial Admin (seed)
-- Password: admin123 (hashed for demo purposes, but in real use should be hashed via PHP)
INSERT INTO admins (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Seed Products
INSERT INTO products (name, description, price, category, size, image) VALUES 
('Classic Leather Jacket', 'Premium black leather jacket for a timeless look.', 199.99, 'Men', 'L', 'mens_leather_jacket.png'),
('Slim-Fit Dress Shirt', 'Elegant white dress shirt perfect for formal occasions.', 49.99, 'Men', 'M', 'mens_slim_shirt.png'),
('Superhero Graphic Tee', 'Vibrant superhero t-shirt for adventurous kids.', 19.99, 'Kids', 'S', 'kids_superhero_tee.png'),
('Classic Denim Overalls', 'Durable and cute denim overalls for toddlers.', 34.99, 'Kids', 'XS', 'kids_denim_overalls.png'),
('Sharp Navy Blazer', 'Sophisticated navy blue blazer with premium tailoring.', 129.99, 'Men', 'L', 'mens_classic_blazer.png'),
('Cozy Casual Hoodie', 'Soft grey hoodie for everyday comfort and style.', 39.99, 'Men', 'M', 'mens_casual_hoodie.png'),
('Cute Animal Pajamas', 'Warm and cozy cotton pajamas with playful prints.', 24.99, 'Kids', 'S', 'kids_pajamas.png'),
('Padded Winter Coat', 'Bright red winter coat to keep your little ones warm.', 59.99, 'Kids', 'M', 'kids_winter_coat.png'),
('Formal Charcoal Trousers', 'Professional charcoal trousers for a sharp look.', 69.99, 'Men', '32', 'mens_formal_trousers.png'),
('Minimalist Graphic Tee', 'Modern cotton t-shirt with a stylish mountain graphic.', 24.99, 'Men', 'M', 'mens_graphic_tee.png');
