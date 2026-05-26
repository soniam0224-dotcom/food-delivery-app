-- ============================================================
-- Food Delivery App - Database Schema + Sample Data
-- Import this file in phpMyAdmin (Step 3)
-- Database name: food_delivery
-- ============================================================

CREATE DATABASE IF NOT EXISTS food_delivery
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE food_delivery;

-- ------------------------------------------------------------
-- USERS (customers + admin)
-- ------------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- FOOD CATEGORIES (Pizza, Burger, etc.)
-- ------------------------------------------------------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- RESTAURANTS
-- ------------------------------------------------------------
CREATE TABLE restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    rating DECIMAL(2, 1) DEFAULT 4.0,
    delivery_time VARCHAR(50) DEFAULT '30-40 mins',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- FOODS / MENU ITEMS
-- ------------------------------------------------------------
CREATE TABLE foods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    is_veg TINYINT(1) NOT NULL DEFAULT 1,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- SHOPPING CART (logged-in users)
-- ------------------------------------------------------------
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    food_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_food (user_id, food_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- ORDERS
-- ------------------------------------------------------------
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    delivery_address TEXT NOT NULL,
    status ENUM(
        'pending',
        'confirmed',
        'preparing',
        'out_for_delivery',
        'delivered',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',
    payment_method ENUM('cod', 'online') NOT NULL DEFAULT 'cod',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- ORDER ITEMS (line items per order)
-- ------------------------------------------------------------
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    food_id INT NOT NULL,
    food_name VARCHAR(150) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- SAMPLE DATA
-- Demo passwords (use in Step 5 login):
--   Admin:    admin@foodapp.com    / admin123
--   Customer: john@example.com    / customer123
--   Customer: jane@example.com    / customer123
-- ============================================================

INSERT INTO users (name, email, password, phone, address, role) VALUES
(
    'Admin User',
    'admin@foodapp.com',
    '$2b$12$omXGSfH/CRkrzzKJK.tns.q6qxc3vuLughioLtMGA7uuI0QEla7sS',
    '9876543210',
    'FoodApp HQ, Main Street',
    'admin'
),
(
    'John Doe',
    'john@example.com',
    '$2b$12$5ujGM1HyyZDm/r8IjQGhh.smk4OVA8y6iEt83sKC/phM5KqQEh7hq',
    '9123456780',
    '12 Park Avenue, City Center',
    'customer'
),
(
    'Jane Smith',
    'jane@example.com',
    '$2b$12$5ujGM1HyyZDm/r8IjQGhh.smk4OVA8y6iEt83sKC/phM5KqQEh7hq',
    '9988776655',
    '45 Lake Road, West Zone',
    'customer'
);

INSERT INTO categories (name, image) VALUES
('Pizza', 'assets/images/categories/pizza.jpg'),
('Burger', 'assets/images/categories/burger.jpg'),
('Biryani', 'assets/images/categories/biryani.jpg'),
('Chinese', 'assets/images/categories/chinese.jpg'),
('Desserts', 'assets/images/categories/desserts.jpg'),
('Beverages', 'assets/images/categories/beverages.jpg'),
('South Indian', 'assets/images/categories/south-indian.jpg'),
('North Indian', 'assets/images/categories/north-indian.jpg');

INSERT INTO restaurants (name, description, image, address, rating, delivery_time, is_active) VALUES
(
    'Pizza Palace',
    'Wood-fired pizzas and Italian sides.',
    'assets/images/restaurants/pizza-palace.jpg',
    '101 Food Street, Downtown',
    4.5,
    '25-35 mins',
    1
),
(
    'Burger Hub',
    'Juicy burgers, fries, and shakes.',
    'assets/images/restaurants/burger-hub.jpg',
    '22 Grill Lane, Midtown',
    4.3,
    '20-30 mins',
    1
),
(
    'Spice Garden',
    'Authentic Indian curries and biryanis.',
    'assets/images/restaurants/spice-garden.jpg',
    '7 Spice Road, Old City',
    4.6,
    '35-45 mins',
    1
),
(
    'Dragon Wok',
    'Noodles, fried rice, and Chinese starters.',
    'assets/images/restaurants/dragon-wok.jpg',
    '88 Asia Block, East Side',
    4.2,
    '30-40 mins',
    1
),
(
    'Sweet Treats',
    'Cakes, ice cream, and desserts.',
    'assets/images/restaurants/sweet-treats.jpg',
    '5 Dessert Plaza, Mall Road',
    4.4,
    '15-25 mins',
    1
);

-- Pizza Palace (restaurant_id = 1)
INSERT INTO foods (restaurant_id, category_id, name, description, price, image, is_veg, is_available) VALUES
(1, 1, 'Margherita Pizza', 'Classic cheese pizza with tomato basil.', 249.00, 'assets/images/foods/margherita.jpg', 1, 1),
(1, 1, 'Farmhouse Pizza', 'Loaded veggies with extra cheese.', 349.00, 'assets/images/foods/farmhouse.jpg', 1, 1),
(1, 1, 'Chicken Supreme', 'Chicken chunks with peppers and cheese.', 399.00, 'assets/images/foods/chicken-supreme.jpg', 0, 1),
(1, 6, 'Cold Coffee', 'Chilled creamy coffee.', 99.00, 'assets/images/foods/cold-coffee.jpg', 1, 1);

-- Burger Hub (restaurant_id = 2)
INSERT INTO foods (restaurant_id, category_id, name, description, price, image, is_veg, is_available) VALUES
(2, 2, 'Veg Classic Burger', 'Crispy patty with fresh veggies.', 149.00, 'assets/images/foods/veg-burger.jpg', 1, 1),
(2, 2, 'Chicken Crunch Burger', 'Spicy chicken patty with mayo.', 199.00, 'assets/images/foods/chicken-burger.jpg', 0, 1),
(2, 2, 'Cheese Fries', 'Golden fries with melted cheese.', 129.00, 'assets/images/foods/cheese-fries.jpg', 1, 1),
(2, 6, 'Chocolate Shake', 'Thick chocolate milkshake.', 119.00, 'assets/images/foods/choco-shake.jpg', 1, 1);

-- Spice Garden (restaurant_id = 3)
INSERT INTO foods (restaurant_id, category_id, name, description, price, image, is_veg, is_available) VALUES
(3, 3, 'Chicken Biryani', 'Aromatic basmati rice with chicken.', 299.00, 'assets/images/foods/chicken-biryani.jpg', 0, 1),
(3, 3, 'Veg Biryani', 'Mixed vegetables with spiced rice.', 249.00, 'assets/images/foods/veg-biryani.jpg', 1, 1),
(3, 8, 'Paneer Butter Masala', 'Creamy paneer curry with naan.', 279.00, 'assets/images/foods/paneer-masala.jpg', 1, 1),
(3, 8, 'Butter Chicken', 'Rich tomato-based chicken curry.', 329.00, 'assets/images/foods/butter-chicken.jpg', 0, 1);

-- Dragon Wok (restaurant_id = 4)
INSERT INTO foods (restaurant_id, category_id, name, description, price, image, is_veg, is_available) VALUES
(4, 4, 'Veg Fried Rice', 'Wok-tossed rice with vegetables.', 189.00, 'assets/images/foods/veg-fried-rice.jpg', 1, 1),
(4, 4, 'Chicken Noodles', 'Stir-fried noodles with chicken.', 219.00, 'assets/images/foods/chicken-noodles.jpg', 0, 1),
(4, 4, 'Manchurian Dry', 'Crispy veg balls in spicy sauce.', 199.00, 'assets/images/foods/manchurian.jpg', 1, 1);

-- Sweet Treats (restaurant_id = 5)
INSERT INTO foods (restaurant_id, category_id, name, description, price, image, is_veg, is_available) VALUES
(5, 5, 'Chocolate Brownie', 'Warm brownie with chocolate sauce.', 149.00, 'assets/images/foods/brownie.jpg', 1, 1),
(5, 5, 'Ice Cream Sundae', 'Vanilla ice cream with toppings.', 129.00, 'assets/images/foods/sundae.jpg', 1, 1),
(5, 6, 'Fresh Lime Soda', 'Refreshing sweet lime drink.', 79.00, 'assets/images/foods/lime-soda.jpg', 1, 1);

-- Sample order (optional demo data for orders page later)
INSERT INTO orders (user_id, restaurant_id, total_amount, delivery_address, status, payment_method, notes) VALUES
(
    2,
    1,
    598.00,
    '12 Park Avenue, City Center',
    'delivered',
    'cod',
    'Ring the doorbell twice.'
);

INSERT INTO order_items (order_id, food_id, food_name, quantity, price) VALUES
(1, 1, 'Margherita Pizza', 1, 249.00),
(1, 2, 'Farmhouse Pizza', 1, 349.00);
