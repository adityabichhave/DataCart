# DataCart - Online Shopping / E-Commerce Database Management System
B.Tech CSE DBMS Mini-Project (Team DataCart, 2 students)

## 1. Introduction
DataCart is a small admin web application to manage **Products, Customers and Categories** of an online store. All data lives in MySQL and every screen performs real SQL operations. Scope is intentionally limited to three tables (no cart, orders or payments).

## 2. Features
- Dashboard: live counts (products, customers, categories), inventory value (SUM), recent products (JOIN), products-per-category (GROUP BY/COUNT), quick actions.
- Products: add, view, edit, delete (with confirmation), live AJAX search by name, category filter, validation (price/stock never negative).
- Customers: add, view, edit, delete (confirmation), live search by name or email, email format check, duplicate email blocked.
- Categories: add, view, edit, delete, duplicate names blocked, product count per category, **deletion blocked while the category has products**.
- Security: PDO prepared statements, server-side validation, HTML escaping (XSS), CSRF tokens on every state-changing form, POST-only deletes, friendly DB error page.

## 3. Technology Stack
HTML5, CSS3, JavaScript, jQuery (AJAX), Bootstrap 5 (+ Bootstrap Icons), PHP (PDO), MySQL, XAMPP, phpMyAdmin.
*Bootstrap/jQuery load from a CDN, so the first page load needs internet access.*

## 4. Database Structure (`datacart_db`)
| Table | Columns |
|---|---|
| categories | **category_id** PK AI, category_name UNIQUE NOT NULL |
| customers | **customer_id** PK AI, name NOT NULL, email UNIQUE NOT NULL, phone, address |
| products | **product_id** PK AI, category_id FK NOT NULL, product_name NOT NULL, description, price DECIMAL(10,2) NOT NULL, stock_quantity INT DEFAULT 0, created_at |

Relationship: **categories 1 --- M products** (`products.category_id -> categories.category_id`, `ON DELETE RESTRICT`, `ON UPDATE CASCADE`). `customers` is an independent entity in this version. Extra constraints: `CHECK (price >= 0)`, `CHECK (stock_quantity >= 0)`.

**Normalization:** 1NF - atomic columns, a PK in every table; 2NF - every PK is a single column, so no partial dependencies; 3NF - category name is stored once in `categories` and referenced by key, so there is no transitive dependency inside `products`.

Demonstration queries (JOIN, GROUP BY, HAVING, aggregates, LIKE, integrity errors) are in `database/viva_queries.sql`.

## 5. Folder Structure
```
datacart/
 index.php (dashboard)    config/database.php
 includes/ header, sidebar, footer, functions (validation, CSRF, queries)
 products/ customers/ categories/  -> index, add, edit, delete (+ _form.php)
 ajax/ search_products, filter_products, search_customers
 database/ datacart_db.sql, viva_queries.sql
 assets/ css/style.css, js/script.js, images/
```

## 6-10. Installation (Windows + XAMPP)
1. Install **XAMPP** (PHP 7.4 or newer) from apachefriends.org.
2. Open **XAMPP Control Panel** -> click **Start** next to **Apache** and **MySQL** (both turn green).
3. Copy the whole `datacart` folder into `C:\xampp\htdocs\`.
4. Open `http://localhost/phpmyadmin` -> **Import** tab -> choose `database/datacart_db.sql` -> **Import** (this creates `datacart_db` with sample data).
5. DB settings are in `config/database.php` (defaults: host `localhost`, user `root`, empty password - the XAMPP default). Change only if yours differ.
6. Open **http://localhost/datacart/**

## 11. Testing each module (manual)
See `TEST_CASES.md` for the full table. Quick walk-through: Products -> Add Product (try empty name, price -5, stock -1) -> edit -> search "watch" -> filter "Shoes" -> delete. Customers -> add with `abc` as email, then a duplicate of `aarav.sharma@example.com`. Categories -> try deleting "Smartphones" (blocked), add "Toys" then delete it (allowed). Refresh any page to confirm data persists, and check the rows in phpMyAdmin.

## 12. Common Errors
| Problem | Fix |
|---|---|
| "Database connection failed" | Start MySQL in XAMPP; import the SQL; check `config/database.php` |
| Apache will not start (port 80 busy) | Close Skype/IIS or change Apache port in `httpd.conf`, then use `http://localhost:8080/datacart/` |
| MySQL will not start (port 3306 busy) | Stop other MySQL service (services.msc) |
| Page has no styling/icons | CDN needs internet; check connection |
| 404 Not Found | Folder must be `htdocs/datacart` (not nested twice) |
| Import error on `CHECK` | Use current XAMPP (MariaDB 10.2+) |
