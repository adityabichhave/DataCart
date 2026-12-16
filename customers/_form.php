<div class="card" style="max-width:760px"><div class="card-body p-4">
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="needs-validation" novalidate>
  <?= csrf_field() ?>
  <div class="row g-3 mb-3">
    <div class="col-md-6"><label class="form-label required">Full Name</label>
      <input type="text" name="name" class="form-control" maxlength="100" required value="<?= e($data['name']) ?>">
      <div class="invalid-feedback">Full name is required.</div></div>
    <div class="col-md-6"><label class="form-label required">Email Address</label>
      <input type="email" name="email" class="form-control" maxlength="150" required value="<?= e($data['email']) ?>">
      <div class="invalid-feedback">Enter a valid email address.</div></div>
    <div class="col-md-6"><label class="form-label">Phone Number</label>
      <input type="text" name="phone" class="form-control" maxlength="15" pattern="[0-9+\- ]{7,15}" value="<?= e($data['phone']) ?>">
      <div class="invalid-feedback">Use 7-15 digits (you may include + or -).</div></div>
  </div>
  <div class="mb-3"><label class="form-label">Address</label>
    <textarea name="address" class="form-control" rows="3"><?= e($data['address']) ?></textarea></div>
  <button class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= e($submitLabel) ?></button>
  <a href="index.php" class="btn btn-light">Cancel</a>
</form></div></div>
