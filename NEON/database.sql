CREATE DATABASE IF NOT EXISTS neon_market
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE neon_market;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100),
    image VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address TEXT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Новый',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NULL,
    product_name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE SET NULL
);

INSERT INTO products (name, description, price, category, image)
SELECT 'Наушники CyberSound',
'Беспроводные наушники с мощным звуком.',
24990, 'Гаджеты',
'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=700'
WHERE NOT EXISTS (
    SELECT 1 FROM products WHERE name = 'Наушники CyberSound'
);

INSERT INTO products (name, description, price, category, image)
SELECT 'Умная лампа Neon Glow',
'Создай атмосферу с RGB-подсветкой.',
12990, 'Для дома',
'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=700'
WHERE NOT EXISTS (
    SELECT 1 FROM products WHERE name = 'Умная лампа Neon Glow'
);

INSERT INTO products (name, description, price, category, image)
SELECT 'Часы Future Watch',
'Стильные умные часы.',
34990, 'Аксессуары',
'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=700'
WHERE NOT EXISTS (
    SELECT 1 FROM products WHERE name = 'Часы Future Watch'
);