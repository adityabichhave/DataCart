<div class="card" style="max-width:560px"><div class="card-body p-4">
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="needs-validation" novalidate>
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label required">Category Name</label>
    <input type="text" name="category_name" class="form-control" maxlength="100" required value="<?= e($data['category_name']) ?>">
    <div class="invalid-feedback">Category name is required.</div></div>
  <button class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= e($submitLabel) ?></button>
  <a href="index.php" class="btn btn-light">Cancel</a>
</form></div></div>
