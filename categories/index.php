<?php
require_once __DIR__ . '/../includes/functions.php';
$cats = $pdo->query('SELECT c.category_id, c.category_name, COUNT(p.product_id) AS product_count
                     FROM categories c LEFT JOIN products p ON p.category_id = c.category_id
                     GROUP BY c.category_id, c.category_name ORDER BY c.category_name')->fetchAll();
$pageTitle = 'Categories'; $active = 'categories';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>All Categories</span>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add Category</a>
  </div>
  <div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>ID</th><th>Category Name</th><th>Products</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($cats as $c): ?>
      <tr><td>#<?= (int)$c['category_id'] ?></td><td class="fw-semibold"><?= e($c['category_name']) ?></td>
        <td><span class="badge badge-soft"><?= (int)$c['product_count'] ?></span></td>
        <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= (int)$c['category_id'] ?>" title="Edit"><i class="bi bi-pencil"></i></a>
          <?= delete_form('delete.php', 'category_id', $c['category_id'], $c['category_name']) ?></td></tr>
    <?php endforeach; if (!$cats): ?><tr><td colspan="4" class="text-center text-muted py-4">No categories yet.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
