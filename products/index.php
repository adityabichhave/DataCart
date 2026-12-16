<?php
require_once __DIR__ . '/../includes/functions.php';
$cats = $pdo->query('SELECT category_id, category_name FROM categories ORDER BY category_name')->fetchAll();
$products = fetch_products($pdo);
$pageTitle = 'Products'; $active = 'products'; $showSearch = true; $searchHint = 'Search products by name…';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
    <span>All Products</span>
    <div class="d-flex gap-2">
      <select id="categoryFilter" class="form-select form-select-sm" style="min-width:170px">
        <option value="0">All categories</option>
        <?php foreach ($cats as $c): ?><option value="<?= (int)$c['category_id'] ?>"><?= e($c['category_name']) ?></option><?php endforeach; ?>
      </select>
      <a href="add.php" class="btn btn-primary btn-sm text-nowrap"><i class="bi bi-plus-lg"></i> Add Product</a>
    </div>
  </div>
  <div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>ID</th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Added</th><th class="text-end">Actions</th></tr></thead>
    <tbody id="liveBody" data-url="../ajax/search_products.php"><?= product_rows($products) ?></tbody>
  </table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
