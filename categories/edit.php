<?php
require_once __DIR__ . '/../includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM categories WHERE category_id = ?'); $st->execute([$id]);
$data = $st->fetch();
if (!$data) { flash('danger', 'Category not found.'); redirect('index.php'); }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) { $errors[] = 'Security token expired. Please try again.'; }
    else {
        [$data, $errors] = validate_category($pdo, $_POST, $id);
        if (!$errors) {
            try {
                $pdo->prepare('UPDATE categories SET category_name = ? WHERE category_id = ?')->execute([$data['category_name'], $id]);
                flash('success', 'Category updated successfully.');
                redirect('index.php');
            } catch (PDOException $ex) {
                $errors[] = $ex->getCode() === '23000' ? 'A category with this name already exists.' : 'Could not update the category.';
            }
        }
    }
}
$pageTitle = 'Edit Category'; $active = 'categories'; $submitLabel = 'Update Category';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_form.php';
include __DIR__ . '/../includes/footer.php';
