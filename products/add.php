<?php
require_once __DIR__ . '/../includes/functions.php';
$cats = $pdo->query('SELECT category_id, category_name FROM categories ORDER BY category_name')->fetchAll();
$data = ['product_name' => '', 'description' => '', 'category_id' => '', 'price' => '', 'stock_quantity' => '0'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) { $errors[] = 'Security token expired. Please try again.'; $data = array_merge($data, array_intersect_key($_POST, $data)); }
    else {
        [$data, $errors] = validate_product($pdo, $_POST);
        if (!$errors) {
            try {
                $st = $pdo->prepare('INSERT INTO products (category_id, product_name, description, price, stock_quantity) VALUES (?,?,?,?,?)');
                $st->execute([$data['category_id'], $data['product_name'], $data['description'], $data['price'], $data['stock_quantity']]);
                flash('success', 'Product "' . $data['product_name'] . '" added successfully.');
                redirect('index.php');
            } catch (PDOException $ex) { $errors[] = 'Could not save the product. Please check the values and try again.'; }
        }
    }
}
$pageTitle = 'Add Product'; $active = 'products'; $submitLabel = 'Save Product';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_form.php';
include __DIR__ . '/../includes/footer.php';
