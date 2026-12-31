CREATE DATABASE IF NOT EXISTS shopsphere_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE shopsphere_db;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 category_id INT NULL,
 name VARCHAR(180) NOT NULL,
 description TEXT,
 price DECIMAL(10,2) NOT NULL DEFAULT 0,
 stock INT NOT NULL DEFAULT 0,
 image VARCHAR(500) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_products_category FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,
 INDEX idx_products_name(name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 total_amount DECIMAL(10,2) NOT NULL,
 status ENUM('Placed','Processing','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Placed',
 payment_method VARCHAR(60) NOT NULL DEFAULT 'Cash on Delivery',
 full_name VARCHAR(120) NOT NULL,
 phone VARCHAR(30) NOT NULL,
 address TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_orders_user FOREIGN KEY(user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT NOT NULL,
 product_id INT NULL,
 product_name VARCHAR(180) NOT NULL,
 price DECIMAL(10,2) NOT NULL,
 quantity INT NOT NULL,
 CONSTRAINT fk_items_order FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 CONSTRAINT fk_items_product FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO categories(name) VALUES
('Fashion'),('Electronics'),('Home & Living'),('Books'),('Accessories'),('Beauty');

INSERT INTO products(category_id,name,description,price,stock,image)
SELECT c.id,'Everyday Backpack','A versatile backpack for daily use.',899.00,25,NULL FROM categories c WHERE c.name='Accessories'
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Everyday Backpack');
INSERT INTO products(category_id,name,description,price,stock,image)
SELECT c.id,'Wireless Headphones','Comfortable wireless headphones for everyday listening.',1499.00,18,NULL FROM categories c WHERE c.name='Electronics'
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Wireless Headphones');
INSERT INTO products(category_id,name,description,price,stock,image)
SELECT c.id,'Classic Cotton T-Shirt','Soft cotton T-shirt for casual wear.',499.00,40,NULL FROM categories c WHERE c.name='Fashion'
AND NOT EXISTS (SELECT 1 FROM products WHERE name='Classic Cotton T-Shirt');

-- After registering your account, promote it to admin using:
-- UPDATE users SET role='admin' WHERE email='your-email@example.com';
