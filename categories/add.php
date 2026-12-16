<?php
require_once __DIR__ . '/../includes/functions.php';
$data = ['category_name' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) { $errors[] = 'Security token expired. Please try again.'; }
    else {
        [$data, $errors] = validate_category($pdo, $_POST);
        if (!$errors) {
            try {
                $pdo->prepare('INSERT INTO categories (category_name) VALUES (?)')->execute([$data['category_name']]);
                flash('success', 'Category "' . $data['category_name'] . '" added successfully.');
                redirect('index.php');
            } catch (PDOException $ex) {
                $errors[] = $ex->getCode() === '23000' ? 'A category with this name already exists.' : 'Could not save the category.';
            }
        }
    }
}
$pageTitle = 'Add Category'; $active = 'categories'; $submitLabel = 'Save Category';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_form.php';
include __DIR__ . '/../includes/footer.php';
