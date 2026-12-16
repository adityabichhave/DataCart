<?php
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
if (!csrf_valid()) { flash('danger', 'Security token expired. Please try again.'); redirect('index.php'); }
$id = (int)($_POST['product_id'] ?? 0);
try {
    $st = $pdo->prepare('DELETE FROM products WHERE product_id = ?'); $st->execute([$id]);
    if ($st->rowCount()) flash('success', 'Product deleted successfully.'); else flash('danger', 'Product not found.');
} catch (PDOException $ex) { flash('danger', 'Could not delete the product.'); }
redirect('index.php');
