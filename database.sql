
CREATE DATABASE mfstore;

USE mfstore;

CREATE TABLE products (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(200),
price VARCHAR(50),
image VARCHAR(255)
);

CREATE TABLE orders (
id INT AUTO_INCREMENT PRIMARY KEY,
customer_name VARCHAR(100),
phone VARCHAR(20),
address TEXT,
product_name VARCHAR(200)
);
