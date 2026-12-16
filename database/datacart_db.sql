-- DataCart: Online Shopping / E-Commerce DBMS
-- Import through phpMyAdmin (Import tab) or: mysql -u root < datacart_db.sql
CREATE DATABASE IF NOT EXISTS datacart_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE datacart_db;

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
  category_id   INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE customers (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL UNIQUE,
  phone       VARCHAR(15),
  address     TEXT
) ENGINE=InnoDB;

CREATE TABLE products (
  product_id     INT AUTO_INCREMENT PRIMARY KEY,
  category_id    INT NOT NULL,
  product_name   VARCHAR(150) NOT NULL,
  description    TEXT,
  price          DECIMAL(10,2) NOT NULL,
  stock_quantity INT NOT NULL DEFAULT 0,
  created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id)
      REFERENCES categories(category_id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_price CHECK (price >= 0),
  CONSTRAINT chk_stock CHECK (stock_quantity >= 0)
) ENGINE=InnoDB;

INSERT INTO categories (category_name) VALUES
('Smartphones'),('Laptops'),('Headphones'),('Watches'),('Clothing'),('Shoes'),('Books'),('Home Appliances');

INSERT INTO products (category_id, product_name, description, price, stock_quantity, created_at) VALUES
(1,'Galaxy S23 5G','6.1-inch AMOLED display, 8GB RAM, 256GB storage',62999.00,25,'2026-10-01 10:00:00'),
(1,'iPhone 14 128GB','A15 Bionic chip, dual-camera system',65999.00,18,'2026-10-03 11:30:00'),
(2,'Dell Inspiron 15','Intel i5, 16GB RAM, 512GB SSD, 15.6-inch FHD',58490.00,12,'2026-10-05 09:15:00'),
(2,'HP Pavilion 14','Ryzen 5, 8GB RAM, 512GB SSD, thin and light',52990.00,9,'2026-10-08 14:20:00'),
(3,'Sony WH-1000XM5','Wireless noise-cancelling over-ear headphones',29990.00,30,'2026-10-10 16:45:00'),
(3,'boAt Rockerz 450','Bluetooth on-ear headphones, 15 hours playback',1499.00,120,'2026-10-12 12:00:00'),
(4,'Fastrack Analog Watch','Stainless steel strap, water resistant',2495.00,45,'2026-10-15 10:10:00'),
(4,'Noise ColorFit Smartwatch','1.8-inch display, heart-rate and SpO2 monitor',2999.00,60,'2026-10-18 13:25:00'),
(5,'Cotton Casual Shirt','100% cotton, regular fit, available in M and L',899.00,150,'2026-10-20 09:40:00'),
(5,'Slim Fit Denim Jeans','Stretch denim, mid-rise, blue wash',1299.00,8,'2026-10-22 17:05:00'),
(6,'Nike Revolution Running Shoes','Lightweight breathable mesh running shoes',3495.00,40,'2026-10-25 11:00:00'),
(6,'Bata Leather Formal Shoes','Black genuine leather lace-up shoes',2199.00,22,'2026-10-27 15:30:00'),
(7,'Database System Concepts','Silberschatz, Korth, Sudarshan - 7th Edition',1150.00,35,'2026-11-01 10:20:00'),
(7,'Atomic Habits','James Clear - build good habits, break bad ones',499.00,80,'2026-11-03 12:50:00'),
(8,'Philips Air Fryer 4.1L','Rapid Air technology, 1400W, digital display',7995.00,15,'2026-11-05 14:00:00'),
(8,'Prestige Induction Cooktop','2000W, push-button controls, auto switch-off',2799.00,0,'2026-11-08 16:10:00');

INSERT INTO customers (name, email, phone, address) VALUES
('Aarav Sharma','aarav.sharma@example.com','9876543210','12 Vijay Nagar, Indore, Madhya Pradesh'),
('Priya Verma','priya.verma@example.com','9823456781','45 Arera Colony, Bhopal, Madhya Pradesh'),
('Rohan Patel','rohan.patel@example.com','9755512345','7 Palasia Square, Indore, Madhya Pradesh'),
('Sneha Joshi','sneha.joshi@example.com','9911223344','23 Napier Town, Jabalpur, Madhya Pradesh'),
('Vikram Singh','vikram.singh@example.com','9898989898','88 MG Road, Ujjain, Madhya Pradesh'),
('Anjali Gupta','anjali.gupta@example.com','9654321870','5 Civil Lines, Gwalior, Madhya Pradesh'),
('Karan Mehta','karan.mehta@example.com','9345678120','61 Sapna Sangeeta Road, Indore, Madhya Pradesh'),
('Neha Agrawal','neha.agrawal@example.com','9425011122','14 Station Road, Maheshwar, Madhya Pradesh');
