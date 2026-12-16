<?php
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
if (!csrf_valid()) { flash('danger', 'Security token expired. Please try again.'); redirect('index.php'); }
$id = (int)($_POST['category_id'] ?? 0);
try {
    $cnt = $pdo->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?'); $cnt->execute([$id]);
    $n = (int)$cnt->fetchColumn();
    if ($n > 0) {
        flash('danger', "This category cannot be deleted because it contains $n product(s). Please reassign or delete those products first.");
    } else {
        $st = $pdo->prepare('DELETE FROM categories WHERE category_id = ?'); $st->execute([$id]);
        if ($st->rowCount()) flash('success', 'Category deleted successfully.'); else flash('danger', 'Category not found.');
    }
} catch (PDOException $ex) {
    // Foreign-key (referential integrity) error 1451 is also caught here as a safety net
    flash('danger', 'Category could not be deleted because it is still in use. Reassign or delete its products first.');
}
redirect('index.php');
