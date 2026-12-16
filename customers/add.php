<?php
require_once __DIR__ . '/../includes/functions.php';
$data = ['name' => '', 'email' => '', 'phone' => '', 'address' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) { $errors[] = 'Security token expired. Please try again.'; }
    else {
        [$data, $errors] = validate_customer($pdo, $_POST);
        if (!$errors) {
            try {
                $st = $pdo->prepare('INSERT INTO customers (name, email, phone, address) VALUES (?,?,?,?)');
                $st->execute([$data['name'], $data['email'], $data['phone'] !== '' ? $data['phone'] : null, $data['address'] !== '' ? $data['address'] : null]);
                flash('success', 'Customer "' . $data['name'] . '" added successfully.');
                redirect('index.php');
            } catch (PDOException $ex) {
                $errors[] = $ex->getCode() === '23000' ? 'This email address is already registered.' : 'Could not save the customer.';
            }
        }
    }
}
$pageTitle = 'Add Customer'; $active = 'customers'; $submitLabel = 'Save Customer';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_form.php';
include __DIR__ . '/../includes/footer.php';
