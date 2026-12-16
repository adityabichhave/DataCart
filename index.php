<?php
require_once __DIR__ . '/includes/functions.php';
$totalProducts   = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalCustomers  = (int)$pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn();
$totalCategories = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$inventoryValue  = (float)$pdo->query('SELECT COALESCE(SUM(price * stock_quantity),0) FROM products')->fetchColumn();
$recent = $pdo->query('SELECT p.product_id, p.product_name, p.price, p.stock_quantity, p.created_at, c.category_name
                       FROM products p INNER JOIN categories c ON p.category_id = c.category_id
                       ORDER BY p.created_at DESC, p.product_id DESC LIMIT 5')->fetchAll();
$perCat = $pdo->query('SELECT c.category_name, COUNT(p.product_id) AS cnt
                       FROM categories c LEFT JOIN products p ON p.category_id = c.category_id
                       GROUP BY c.category_id, c.category_name ORDER BY cnt DESC, c.category_name')->fetchAll();
$maxCnt = max(1, ...array_column($perCat ?: [['cnt' => 1]], 'cnt'));

$pageTitle = 'Dashboard'; $active = 'dashboard';
include __DIR__ . '/includes/header.php';
$stats = [
  ['Products', $totalProducts, 'bi-box-seam'], ['Customers', $totalCustomers, 'bi-people'],
  ['Categories', $totalCategories, 'bi-tags'], ['Inventory Value', '₹' . number_format($inventoryValue), 'bi-currency-rupee'],
];
?>
<div class="row g-3 mb-4">
  <?php foreach ($stats as [$label, $val, $icon]): ?>
  <div class="col-6 col-xl-3"><div class="card stat-card"><div class="card-body d-flex align-items-center gap-3">
    <div class="icon"><i class="bi <?= $icon ?>"></i></div>
    <div><div class="value"><?= e($val) ?></div><div class="text-muted small"><?= e($label) ?></div></div>
  </div></div></div>
  <?php endforeach; ?>
</div>

<div class="card mb-4"><div class="card-body d-flex flex-wrap gap-2 align-items-center">
  <span class="fw-semibold me-2">Quick actions</span>
  <a href="products/add.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Product</a>
  <a href="customers/add.php" class="btn btn-outline-primary"><i class="bi bi-person-plus"></i> Add Customer</a>
  <a href="categories/add.php" class="btn btn-outline-primary"><i class="bi bi-tag"></i> Add Category</a>
</div></div>

<div class="row g-3">
  <div class="col-lg-8"><div class="card h-100">
    <div class="card-header d-flex justify-content-between">Recently Added Products <a href="products/index.php" class="small text-decoration-none">View all</a></div>
    <div class="table-responsive"><table class="table table-hover mb-0">
      <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Added</th></tr></thead><tbody>
      <?php foreach ($recent as $r): ?>
        <tr><td class="fw-semibold"><?= e($r['product_name']) ?></td><td><span class="badge badge-soft"><?= e($r['category_name']) ?></span></td>
        <td>₹<?= number_format($r['price'], 2) ?></td><td><?= (int)$r['stock_quantity'] ?></td><td class="text-nowrap"><?= e(date('d M Y', strtotime($r['created_at']))) ?></td></tr>
      <?php endforeach; if (!$recent): ?><tr><td colspan="5" class="text-center text-muted py-4">No products yet.</td></tr><?php endif; ?>
      </tbody></table></div>
  </div></div>
  <div class="col-lg-4"><div class="card h-100">
    <div class="card-header">Products per Category</div>
    <div class="card-body">
      <?php foreach ($perCat as $c): ?>
        <div class="mb-3"><div class="d-flex justify-content-between small"><span><?= e($c['category_name']) ?></span><b><?= (int)$c['cnt'] ?></b></div>
        <div class="bar"><span style="width:<?= round($c['cnt'] / $maxCnt * 100) ?>%"></span></div></div>
      <?php endforeach; if (!$perCat): ?><p class="text-muted mb-0">No categories yet.</p><?php endif; ?>
    </div>
  </div></div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
