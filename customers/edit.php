<?php
require_once __DIR__ . '/../includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM customers WHERE customer_id = ?'); $st->execute([$id]);
$data = $st->fetch();
if (!$data) { flash('danger', 'Customer not found.'); redirect('index.php'); }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) { $errors[] = 'Security token expired. Please try again.'; }
    else {
        [$data, $errors] = validate_customer($pdo, $_POST, $id);
        if (!$errors) {
            try {
                $up = $pdo->prepare('UPDATE customers SET name=?, email=?, phone=?, address=? WHERE customer_id=?');
                $up->execute([$data['name'], $data['email'], $data['phone'] !== '' ? $data['phone'] : null, $data['address'] !== '' ? $data['address'] : null, $id]);
                flash('success', 'Customer updated successfully.');
                redirect('index.php');
            } catch (PDOException $ex) {
                $errors[] = $ex->getCode() === '23000' ? 'This email address is already registered.' : 'Could not update the customer.';
            }
        }
    }
}
$pageTitle = 'Edit Customer'; $active = 'customers'; $submitLabel = 'Update Customer';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_form.php';
include __DIR__ . '/../includes/footer.php';
