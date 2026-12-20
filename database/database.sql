CREATE DATABASE IF NOT EXISTS group4_store
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE group4_store;



-- 1. USERS TABLE
-- 

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30),
    address TEXT,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- 2. CATEGORIES TABLE
-- ==========================================

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ==========================================
-- 3. PRODUCTS TABLE
-- ==========================================

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT '',
    category_id INT NOT NULL,
    featured BOOLEAN DEFAULT FALSE,

    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================
-- 4. ORDERS TABLE
-- ==========================================

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL,
    address TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',

    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================
-- 5. ORDER ITEMS TABLE
-- ==========================================

CREATE TABLE order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,

    CONSTRAINT fk_items_order
        FOREIGN KEY (order_id)
        REFERENCES orders(order_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_items_product
        FOREIGN KEY (product_id)
        REFERENCES products(product_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ==========================================
-- 6. POSTS TABLE
-- ==========================================

CREATE TABLE posts (
    post_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) DEFAULT '',
    post_date DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- 7. MESSAGES TABLE
-- ==========================================

CREATE TABLE messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- ==========================================
-- SAMPLE CATEGORIES
-- ==========================================

INSERT INTO categories (name) VALUES
('Football'),
('Cricket'),
('Formula 1');


-- ==========================================
-- SAMPLE PRODUCTS (20 PRODUCTS)
-- Prices in PKR
-- ==========================================

INSERT INTO products
(name, description, price, stock, image, category_id, featured)
VALUES

-- FOOTBALL (6)

('Football Jersey',
 'Premium football jersey designed for comfort and performance.',
 3499, 30, '', 1, TRUE),

('Football Boots',
 'Durable football boots designed for grip and stability.',
 8499, 20, '', 1, TRUE),

('Goalkeeper Gloves',
 'Comfortable goalkeeper gloves with enhanced grip.',
 3250, 25, '', 1, FALSE),

('Shin Guards',
 'Protective shin guards for football training and matches.',
 1499, 40, '', 1, FALSE),

('Training Kit',
 'Complete football training kit for everyday practice.',
 4200, 20, '', 1, FALSE),

('Full Outfit',
 'Complete premium football outfit.',
 19500, 10, '', 1, FALSE),

-- CRICKET (7)

('Cricket Ball',
 'Quality cricket ball suitable for practice and matches.',
 1250, 40, '', 2, FALSE),

('Batting Gloves',
 'Comfortable batting gloves offering protection and grip.',
 3800, 25, '', 2, TRUE),

('Cricket Pads',
 'Protective batting pads designed for comfort.',
 6500, 20, '', 2, FALSE),

('Cricket Helmet',
 'Protective cricket helmet for batting.',
 4990, 15, '', 2, FALSE),

('Accessories Bundle',
 'A collection of essential cricket accessories.',
 11490, 12, '', 2, FALSE),

('Cricket Jersey',
 'Breathable cricket jersey for players and supporters.',
 2999, 30, '', 2, FALSE),

('Cricket Full Outfit',
 'Complete cricket clothing and equipment outfit.',
 17500, 10, '', 2, FALSE),

-- FORMULA 1 (7)

('Racing Shirt',
 'Premium motorsport-inspired racing shirt.',
 3999, 25, '', 3, TRUE),

('Team Cap',
 'Formula 1 inspired team cap.',
 1850, 30, '', 3, FALSE),

('Racing Jacket',
 'Stylish racing jacket with a premium finish.',
 7500, 15, '', 3, FALSE),

('Racing Hoodie',
 'Comfortable motorsport-inspired hoodie.',
 5499, 20, '', 3, FALSE),

('Racing Gloves',
 'Motorsport-inspired racing gloves.',
 4500, 15, '', 3, FALSE),

('Merchandise',
 'Formula 1 inspired merchandise collection.',
 1200, 40, '', 3, FALSE),

('Racing Full Outfit',
 'Complete premium racing-inspired outfit.',
 16999, 10, '', 3, FALSE);


-- ==========================================
-- SAMPLE POSTS (6 POSTS)
-- ==========================================

INSERT INTO posts (title, description, image, post_date)
VALUES

('The Spirit of Football',
 'Explore the passion, teamwork and dedication that make football one of the worlds most popular sports.',
 '', '2026-09-05 10:00:00'),

('Cricket: A Game of Strategy',
 'Discover how preparation, teamwork and strategy contribute to success in cricket.',
 '', '2026-09-12 10:00:00'),

('Inside the World of Formula 1',
 'Explore the excitement, technology and competition behind Formula 1 racing.',
 '', '2026-09-19 10:00:00'),

('Choosing the Right Sportswear',
 'Learn why comfort, quality and suitable sportswear matter during training and competition.',
 '', '2026-09-26 10:00:00'),

('Training Beyond the Game',
 'Consistency, discipline and preparation are important parts of every athletes journey.',
 '', '2026-10-03 10:00:00'),

('ATHLÉRA Sports Collection',
 'Discover the ATHLÉRA collection featuring football, cricket and Formula 1 inspired products.',
 '', '2026-10-10 10:00:00');


-- ==========================================
-- SAMPLE TEST USERS (3 USERS)
-- ==========================================

-- All three accounts use the password:
-- Athlera@123
--
-- Passwords are stored as PHP-compatible
-- password_hash() hashes.

INSERT INTO users
(name, email, password, phone, address, role)
VALUES

('ATHLÉRA Administrator',
 'admin@athlera.local',
 '$2y$12$pfb4BS8CQZJBehaDCF4lm.vyeojlW80HXV9M3DN/GOGjmGauWaWS6',
 '03000000001',
 'Islamabad, Pakistan',
 'admin'),

('Test Customer One',
 'customer1@athlera.local',
 '$2y$12$pfb4BS8CQZJBehaDCF4lm.vyeojlW80HXV9M3DN/GOGjmGauWaWS6',
 '03000000002',
 'Islamabad, Pakistan',
 'customer'),

('Test Customer Two',
 'customer2@athlera.local',
 '$2y$12$pfb4BS8CQZJBehaDCF4lm.vyeojlW80HXV9M3DN/GOGjmGauWaWS6',
 '03000000003',
 'Rawalpindi, Pakistan',
 'customer');


-- ==========================================
-- END OF DATABASE
-- ==========================================
