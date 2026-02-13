CREATE DATABASE mmbrs;
USE mmbrs;

-- USERS
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    balance DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ORDERS
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_type VARCHAR(50),
    quantity INT,
    invite_link TEXT,
    price DECIMAL(10,2),
    payment_method VARCHAR(50),
    payment_status VARCHAR(50) DEFAULT 'pending',
    supplier_order_id VARCHAR(255),
    delivery_data TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- PAYMENTS (Heleket invoices)
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_id INT NULL,
    heleket_invoice_id VARCHAR(255),
    amount DECIMAL(10,2),
    type VARCHAR(50), -- order / balance_topup
    status VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SETTINGS
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_api_key TEXT,
    heleket_api_key TEXT,
    heleket_webhook_secret TEXT
);

-- ADMIN USER (default)
INSERT INTO users (email, password, balance)
VALUES ('7hepeter@gmail.com', '$2y$10$examplehashreplace', 0);


INSERT INTO settings (supplier_api_key, heleket_api_key)
VALUES ('', '');

ALTER TABLE settings ADD members_price DECIMAL(10,2) DEFAULT 0.05;
ALTER TABLE settings ADD boosts_price DECIMAL(10,2) DEFAULT 2.00;
