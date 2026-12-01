CREATE DATABASE santapin;
USE santapin;

CREATE TABLE users (
    user_id VARCHAR(10) PRIMARY KEY,
    nim VARCHAR(20) UNIQUE NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20) NULL
);

CREATE TABLE menus (
    menu_id VARCHAR(10) PRIMARY KEY,
    menu_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NULL,
    price INT NOT NULL,
    image_path VARCHAR(255) NULL,
    status_menu TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE ingredients (
    ingredient_id VARCHAR(10) PRIMARY KEY,
    ingredient_name VARCHAR(100) NOT NULL,
    unit VARCHAR(20) NOT NULL,
    cost_per_unit INT NOT NULL
);

CREATE TABLE menu_ingredients (
    menu_ingredient_id VARCHAR(10) PRIMARY KEY,
    menu_id VARCHAR(10) NOT NULL,
    ingredient_id VARCHAR(10) NOT NULL,
    quantity_needed DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (menu_id) REFERENCES menus(menu_id) ON DELETE CASCADE,
    FOREIGN KEY (ingredient_id) REFERENCES ingredients(ingredient_id) ON DELETE CASCADE
);

CREATE TABLE orders (
    order_id VARCHAR(10) PRIMARY KEY,
    user_id VARCHAR(10) NOT NULL,
    order_date DATE NOT NULL,
    total_price INT NOT NULL,
    status_order ENUM('menunggu', 'diproses', 'selesai', 'batal') NOT NULL DEFAULT 'menunggu',
    order_note TEXT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE order_details (
    orderdetail_id VARCHAR(10) PRIMARY KEY,
    order_id VARCHAR(10) NOT NULL,
    menu_id VARCHAR(10) NOT NULL,
    quantity INT NOT NULL,
    unit_price INT NOT NULL,
    unit_ingredient_cost INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menus(menu_id) ON DELETE RESTRICT
);