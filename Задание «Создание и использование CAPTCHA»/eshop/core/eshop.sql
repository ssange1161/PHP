-- eshop
CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;

DROP TABLE IF EXISTS ordered_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS catalog;
DROP TABLE IF EXISTS admins;

CREATE TABLE catalog (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title   VARCHAR(255) NOT NULL,
    author  VARCHAR(255) NOT NULL,
    price   DECIMAL(10,2) UNSIGNED NOT NULL,
    pubyear SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(64) NOT NULL UNIQUE,
    customer VARCHAR(255) NOT NULL,
    email    VARCHAR(255) NOT NULL,
    phone    VARCHAR(64)  NOT NULL,
    address  VARCHAR(500) NOT NULL,
    created  INT UNSIGNED NOT NULL          -- unix timestamp
) ENGINE=InnoDB;

CREATE TABLE ordered_items (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(64)  NOT NULL,
    item_id  INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    INDEX (order_id)
) ENGINE=InnoDB;

CREATE TABLE admins (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    login    VARCHAR(64)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,         -- password_hash()
    email    VARCHAR(255) NOT NULL,
    created  INT UNSIGNED NOT NULL          -- unix timestamp
) ENGINE=InnoDB;

DELIMITER //

CREATE PROCEDURE spAddItemToCatalog(IN p_title VARCHAR(255), IN p_author VARCHAR(255),
                                    IN p_price DECIMAL(10,2), IN p_pubyear SMALLINT UNSIGNED)
BEGIN
    INSERT INTO catalog (title, author, price, pubyear) VALUES (p_title, p_author, p_price, p_pubyear);
END//

CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT id, title, author, price, pubyear FROM catalog ORDER BY id;
END//

-- p_ids: список id через запятую, например '2,15'
CREATE PROCEDURE spGetItemsForBasket(IN p_ids TEXT)
BEGIN
    SELECT id, title, author, price, pubyear FROM catalog
    WHERE FIND_IN_SET(id, p_ids) > 0 ORDER BY id;
END//

CREATE PROCEDURE spSaveOrder(IN p_order_id VARCHAR(64), IN p_customer VARCHAR(255), IN p_email VARCHAR(255),
                             IN p_phone VARCHAR(64), IN p_address VARCHAR(500), IN p_created INT UNSIGNED)
BEGIN
    INSERT INTO orders (order_id, customer, email, phone, address, created)
    VALUES (p_order_id, p_customer, p_email, p_phone, p_address, p_created);
END//

CREATE PROCEDURE spSaveOrderedItems(IN p_order_id VARCHAR(64), IN p_item_id INT UNSIGNED, IN p_quantity INT UNSIGNED)
BEGIN
    INSERT INTO ordered_items (order_id, item_id, quantity) VALUES (p_order_id, p_item_id, p_quantity);
END//

CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT id, order_id, customer, email, phone, address, created FROM orders ORDER BY id DESC;
END//

CREATE PROCEDURE spGetOrderedItems(IN p_order_id VARCHAR(64))
BEGIN
    SELECT c.id, c.title, c.author, c.price, c.pubyear, oi.quantity
    FROM ordered_items oi JOIN catalog c ON c.id = oi.item_id
    WHERE oi.order_id = p_order_id ORDER BY oi.id;
END//

CREATE PROCEDURE spSaveAdmin(IN p_login VARCHAR(64), IN p_password VARCHAR(255),
                             IN p_email VARCHAR(255), IN p_created INT UNSIGNED)
BEGIN
    INSERT INTO admins (login, password, email, created) VALUES (p_login, p_password, p_email, p_created);
END//

CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(64))
BEGIN
    SELECT id, login, password, email, created FROM admins WHERE login = p_login LIMIT 1;
END//

DELIMITER ;

-- Первый администратор: логин admin, пароль admin  (СМЕНИТЕ после первого входа!)
INSERT INTO admins (login, password, email, created)
VALUES ('admin', '$2y$10$LTwbZ9TWFtyrM/ZIY95X8e.WfXe0AOOqJXTCcjww8z4/VsXQsirr6', 'admin@email.info', UNIX_TIMESTAMP());
