-- Demonstration queries for viva (run in phpMyAdmin > SQL tab)
USE datacart_db;

-- 1. INNER JOIN: products with their category names
SELECT p.product_id, p.product_name, c.category_name, p.price
FROM products p INNER JOIN categories c ON p.category_id = c.category_id
ORDER BY c.category_name, p.product_name;

-- 2. GROUP BY + COUNT: number of products per category (LEFT JOIN keeps empty categories)
SELECT c.category_name, COUNT(p.product_id) AS total_products
FROM categories c LEFT JOIN products p ON c.category_id = p.category_id
GROUP BY c.category_id, c.category_name ORDER BY total_products DESC;

-- 3. Aggregate functions
SELECT COUNT(*) AS products, MIN(price) AS cheapest, MAX(price) AS costliest,
       ROUND(AVG(price),2) AS avg_price, SUM(price * stock_quantity) AS inventory_value
FROM products;

-- 4. WHERE + LIKE (search)
SELECT * FROM products WHERE product_name LIKE '%watch%';
SELECT * FROM customers WHERE name LIKE '%sharma%' OR email LIKE '%sharma%';

-- 5. GROUP BY + HAVING: categories whose stock total is above 50
SELECT c.category_name, SUM(p.stock_quantity) AS total_stock
FROM categories c INNER JOIN products p ON p.category_id = c.category_id
GROUP BY c.category_id, c.category_name HAVING total_stock > 50;

-- 6. Referential integrity: this DELETE FAILS because Smartphones has products (error 1451)
-- DELETE FROM categories WHERE category_id = 1;

-- 7. Constraint check: this INSERT FAILS (negative price violates chk_price)
-- INSERT INTO products (category_id, product_name, price, stock_quantity) VALUES (1,'Bad Item',-5,1);

-- 8. Keys / constraints metadata
SHOW CREATE TABLE products;
SELECT TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'datacart_db' AND REFERENCED_TABLE_NAME IS NOT NULL;
