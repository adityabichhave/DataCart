<?php
$links = [
  'dashboard'  => ['Dashboard',  'bi-speedometer2', BASE_URL . '/index.php'],
  'products'   => ['Products',   'bi-box-seam',     BASE_URL . '/products/index.php'],
  'customers'  => ['Customers',  'bi-people',       BASE_URL . '/customers/index.php'],
  'categories' => ['Categories', 'bi-tags',         BASE_URL . '/categories/index.php'],
];
?>
<aside class="offcanvas-lg offcanvas-start sidebar" tabindex="-1" id="sidebar">
  <div class="sidebar-brand">
    <span><i class="bi bi-cart3"></i> Data<b>Cart</b></span>
    <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button>
  </div>
  <nav class="nav flex-column px-3">
    <?php foreach ($links as $key => [$label, $icon, $url]): ?>
      <a class="nav-link <?= $active === $key ? 'active' : '' ?>" href="<?= $url ?>"><i class="bi <?= $icon ?>"></i><?= $label ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="sidebar-foot">Online Shopping DBMS<br>B.Tech CSE Mini-Project</div>
</aside>
