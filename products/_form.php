<div class="card" style="max-width:760px"><div class="card-body p-4">
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="needs-validation" novalidate>
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label required">Product Name</label>
    <input type="text" name="product_name" class="form-control" maxlength="150" required value="<?= e($data['product_name']) ?>">
    <div class="invalid-feedback">Product name is required.</div></div>
  <div class="mb-3"><label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3"><?= e($data['description']) ?></textarea></div>
  <div class="row g-3 mb-3">
    <div class="col-md-4"><label class="form-label required">Category</label>
      <select name="category_id" class="form-select" required><option value="">Select…</option>
        <?php foreach ($cats as $c): ?><option value="<?= (int)$c['category_id'] ?>" <?= (string)$data['category_id'] === (string)$c['category_id'] ? 'selected' : '' ?>><?= e($c['category_name']) ?></option><?php endforeach; ?>
      </select><div class="invalid-feedback">Please choose a category.</div></div>
    <div class="col-md-4"><label class="form-label required">Price (₹)</label>
      <input type="number" name="price" class="form-control" min="0" step="0.01" required value="<?= e($data['price']) ?>">
      <div class="invalid-feedback">Enter a price of 0 or more.</div></div>
    <div class="col-md-4"><label class="form-label required">Stock Quantity</label>
      <input type="number" name="stock_quantity" class="form-control" min="0" step="1" required value="<?= e($data['stock_quantity']) ?>">
      <div class="invalid-feedback">Enter a stock of 0 or more.</div></div>
  </div>
  <button class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= e($submitLabel) ?></button>
  <a href="index.php" class="btn btn-light">Cancel</a>
</form></div></div>
