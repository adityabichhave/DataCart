<?php
require_once __DIR__ . '/../includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM products WHERE product_id = ?'); $st->execute([$id]);
$data = $st->fetch();
if (!$data) { flash('danger', 'Product not found.'); redirect('index.php'); }
$cats = $pdo->query('SELECT category_id, category_name FROM categories ORDER BY category_name')->fetchAll();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) { $errors[] = 'Security token expired. Please try again.'; }
    else {
        [$data, $errors] = validate_product($pdo, $_POST);
        if (!$errors) {
            try {
                $up = $pdo->prepare('UPDATE products SET category_id=?, product_name=?, description=?, price=?, stock_quantity=? WHERE product_id=?');
                $up->execute([$data['category_id'], $data['product_name'], $data['description'], $data['price'], $data['stock_quantity'], $id]);
                flash('success', 'Product updated successfully.');
                redirect('index.php');
            } catch (PDOException $ex) { $errors[] = 'Could not update the product. Please check the values and try again.'; }
        }
    }
}
$pageTitle = 'Edit Product'; $active = 'products'; $submitLabel = 'Update Product';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_form.php';
include __DIR__ . '/../includes/footer.php';
