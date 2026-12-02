CREATE DATABASE IF NOT EXISTS product_db;
USE product_db;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL
);

INSERT INTO products (product_name, category, price, stock) VALUES
('Ballpen (Blue)', 'School Supplies', 12.00, 50),
('Ruled Pad Paper', 'School Supplies', 28.75, 35),
('Plastic Folder', 'Office Supplies', 9.50, 120);
