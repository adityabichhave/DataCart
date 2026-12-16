<?php
require_once __DIR__ . '/../includes/functions.php';
$customers = fetch_customers($pdo);
$pageTitle = 'Customers'; $active = 'customers'; $showSearch = true; $searchHint = 'Search by name or email…';
include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>All Customers</span>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Add Customer</a>
  </div>
  <div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th class="text-end">Actions</th></tr></thead>
    <tbody id="liveBody" data-url="../ajax/search_customers.php"><?= customer_rows($customers) ?></tbody>
  </table></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
