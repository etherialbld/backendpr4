CREATE DATABASE IF NOT EXISTS appDB;
CREATE USER IF NOT EXISTS 'user'@'%' IDENTIFIED BY 'password';
GRANT SELECT, UPDATE, INSERT, DELETE ON appDB.* TO 'user'@'%';
FLUSH PRIVILEGES;

USE appDB;
CREATE TABLE IF NOT EXISTS users (
  ID INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(20) NOT NULL,
  surname VARCHAR(40) NOT NULL,
  PRIMARY KEY (ID)
);

CREATE TABLE IF NOT EXISTS orders (
    ID INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    quantity INT(11) NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('new','processing','done','cancelled') DEFAULT 'new',
    PRIMARY KEY (ID),
    FOREIGN KEY (user_id) REFERENCES users(ID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS sessions (
    id VARBINARY(256) NOT NULL,
    data BLOB NOT NULL,
    last_activity INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    INDEX (last_activity)
);

CREATE TABLE IF NOT EXISTS pdf_files (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    filename VARCHAR(255) NOT NULL,
    size INT UNSIGNED NOT NULL,
    content MEDIUMBLOB NOT NULL,
    PRIMARY KEY (id)
) DEFAULT CHARSET=utf8mb4;

-- users

INSERT INTO users (name, surname)
SELECT * FROM (SELECT 'Alex', 'Rover') AS tmp
WHERE NOT EXISTS (
    SELECT name FROM users WHERE name = 'Alex' AND surname = 'Rover'
) LIMIT 1;

INSERT INTO users (name, surname)
SELECT * FROM (SELECT 'Bob', 'Marley') AS tmp
WHERE NOT EXISTS (
    SELECT name FROM users WHERE name = 'Bob' AND surname = 'Marley'
) LIMIT 1;

INSERT INTO users (name, surname)
SELECT * FROM (SELECT 'Kate', 'Yandson') AS tmp
WHERE NOT EXISTS (
    SELECT name FROM users WHERE name = 'Kate' AND surname = 'Yandson'
) LIMIT 1;

INSERT INTO users (name, surname)
SELECT * FROM (SELECT 'Lilo', 'Black') AS tmp
WHERE NOT EXISTS (
    SELECT name FROM users WHERE name = 'Lilo' AND surname = 'Black'
) LIMIT 1;

-- orders

INSERT INTO orders (user_id, product_name, quantity, price)
SELECT * FROM (SELECT 1 AS user_id, 'A5 wagyu' AS product_name, 1 AS quantity, 1200.00 AS price) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM orders WHERE user_id = 1 AND product_name = 'A5 wagyu'
) LIMIT 1;

INSERT INTO orders (user_id, product_name, quantity, price)
SELECT * FROM (SELECT 1 AS user_id, 'onion' AS product_name, 2 AS quantity, 25.50 AS price) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM orders WHERE user_id = 1 AND product_name = 'onion'
) LIMIT 1;

INSERT INTO orders (user_id, product_name, quantity, price)
SELECT * FROM (SELECT 2 AS user_id, 'sweet potato' AS product_name, 1 AS quantity, 80.00 AS price) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM orders WHERE user_id = 2 AND product_name = 'sweet potato'
) LIMIT 1;

INSERT INTO orders (user_id, product_name, quantity, price)
SELECT * FROM (SELECT 3 AS user_id, 'choice chuckroll' AS product_name, 1 AS quantity, 350.00 AS price) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM orders WHERE user_id = 3 AND product_name = 'choice chuckroll'
) LIMIT 1;

INSERT INTO orders (user_id, product_name, quantity, price)
SELECT * FROM (SELECT 4 AS user_id, 'cheese block' AS product_name, 1 AS quantity, 120.00 AS price) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM orders WHERE user_id = 4 AND product_name = 'cheese block'
) LIMIT 1;
