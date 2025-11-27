
CREATE DATABASE IF NOT EXISTS eshop
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE eshop;


CREATE TABLE IF NOT EXISTS catalog (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    title   VARCHAR(255) NOT NULL,
    author  VARCHAR(255) NOT NULL,
    price   DECIMAL(10,2) NOT NULL,
    pubyear INT NOT NULL
);


CREATE TABLE IF NOT EXISTS orders (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    order_id  VARCHAR(64) NOT NULL UNIQUE,
    customer  VARCHAR(255) NOT NULL,
    email     VARCHAR(255) NOT NULL,
    phone     VARCHAR(50)  NOT NULL,
    address   VARCHAR(255) NOT NULL,
    created   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS ordered_items (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    order_id  VARCHAR(64) NOT NULL,
    item_id   INT NOT NULL,
    quantity  INT NOT NULL,
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_order_items_item
        FOREIGN KEY (item_id) REFERENCES catalog(id)
        ON DELETE RESTRICT
);


CREATE TABLE IF NOT EXISTS admins (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    login    VARCHAR(64) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email    VARCHAR(255) NOT NULL,
    created  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

DELIMITER $$


DROP PROCEDURE IF EXISTS spAddItemToCatalog $$
CREATE PROCEDURE spAddItemToCatalog(
    IN p_title   VARCHAR(255),
    IN p_author  VARCHAR(255),
    IN p_price   DECIMAL(10,2),
    IN p_pubyear INT
)
BEGIN
    INSERT INTO catalog(title, author, price, pubyear)
    VALUES (p_title, p_author, p_price, p_pubyear);
END $$


DROP PROCEDURE IF EXISTS spGetCatalog $$
CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT * FROM catalog ORDER BY id DESC;
END $$

DROP PROCEDURE IF EXISTS spGetItemsForBasket $$
CREATE PROCEDURE spGetItemsForBasket(
    IN p_ids VARCHAR(255)
)
BEGIN
    SET p_ids = TRIM(BOTH ',' FROM p_ids);
    IF p_ids = '' OR p_ids IS NULL THEN
        SELECT * FROM catalog WHERE 1 = 0;
    ELSE
        SET @sql = CONCAT('SELECT * FROM catalog WHERE id IN (', p_ids, ')');
        PREPARE stmt FROM @sql;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;
    END IF;
END $$

DROP PROCEDURE IF EXISTS spSaveOrder $$
CREATE PROCEDURE spSaveOrder(
    IN p_order_id VARCHAR(64),
    IN p_customer VARCHAR(255),
    IN p_email    VARCHAR(255),
    IN p_phone    VARCHAR(50),
    IN p_address  VARCHAR(255)
)
BEGIN
    INSERT INTO orders(order_id, customer, email, phone, address)
    VALUES(p_order_id, p_customer, p_email, p_phone, p_address);
END $$

DROP PROCEDURE IF EXISTS spSaveOrderedItems $$
CREATE PROCEDURE spSaveOrderedItems(
    IN p_order_id VARCHAR(64),
    IN p_item_id  INT,
    IN p_quantity INT
)
BEGIN
    INSERT INTO ordered_items(order_id, item_id, quantity)
    VALUES(p_order_id, p_item_id, p_quantity);
END $$

DROP PROCEDURE IF EXISTS spGetOrders $$
CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT * FROM orders ORDER BY created DESC;
END $$

DROP PROCEDURE IF EXISTS spGetOrderedItems $$
CREATE PROCEDURE spGetOrderedItems(
    IN p_order_id VARCHAR(64)
)
BEGIN
    SELECT oi.order_id, oi.item_id, oi.quantity,
           c.title, c.author, c.price, c.pubyear
    FROM ordered_items oi
    JOIN catalog c ON c.id = oi.item_id
    WHERE oi.order_id = p_order_id;
END $$

DROP PROCEDURE IF EXISTS spSaveAdmin $$
CREATE PROCEDURE spSaveAdmin(
    IN p_login    VARCHAR(64),
    IN p_password VARCHAR(255),
    IN p_email    VARCHAR(255)
)
BEGIN
    INSERT INTO admins(login, password, email)
    VALUES(p_login, p_password, p_email);
END $$

DROP PROCEDURE IF EXISTS spGetAdmin $$
CREATE PROCEDURE spGetAdmin(
    IN p_login VARCHAR(64)
)
BEGIN
    SELECT * FROM admins WHERE login = p_login;
END $$

DELIMITER ;
