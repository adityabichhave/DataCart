<?php
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
if (!csrf_valid()) { flash('danger', 'Security token expired. Please try again.'); redirect('index.php'); }
$id = (int)($_POST['customer_id'] ?? 0);
try {
    $st = $pdo->prepare('DELETE FROM customers WHERE customer_id = ?'); $st->execute([$id]);
    if ($st->rowCount()) flash('success', 'Customer deleted successfully.'); else flash('danger', 'Customer not found.');
} catch (PDOException $ex) { flash('danger', 'Could not delete the customer.'); }
redirect('index.php');
