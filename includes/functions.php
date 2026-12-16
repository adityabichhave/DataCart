<?php
require_once __DIR__ . '/../config/database.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

/* ---------- Fallbacks if the mbstring extension is disabled ---------- */
if (!function_exists('mb_strlen')) { function mb_strlen($s) { return preg_match_all('/./us', (string)$s); } }
if (!function_exists('mb_substr')) { function mb_substr($s, $start, $len = null) { return implode('', array_slice(preg_split('//u', (string)$s, -1, PREG_SPLIT_NO_EMPTY), $start, $len)); } }

/* ---------- Basic helpers ---------- */
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }          // XSS protection
function redirect($url) { header('Location: ' . $url); exit; }
function flash($type, $msg) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }

/* ---------- CSRF protection ---------- */
function csrf_token() {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">'; }
function csrf_valid() {
    return isset($_POST['csrf_token'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf_token']);
}

/* ---------- Validation ---------- */
function validate_product(PDO $pdo, array $in) {
    $d = [
        'product_name'   => trim($in['product_name'] ?? ''),
        'description'    => trim($in['description'] ?? ''),
        'category_id'    => trim($in['category_id'] ?? ''),
        'price'          => trim($in['price'] ?? ''),
        'stock_quantity' => trim($in['stock_quantity'] ?? ''),
    ];
    $err = [];
    if ($d['product_name'] === '') $err[] = 'Product name is required.';
    elseif (mb_strlen($d['product_name']) > 150) $err[] = 'Product name must be at most 150 characters.';
    if (mb_strlen($d['description']) > 5000) $err[] = 'Description is too long.';
    if (!ctype_digit($d['category_id'])) {
        $err[] = 'Please select a category.';
    } else {
        $s = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE category_id = ?');
        $s->execute([$d['category_id']]);
        if (!$s->fetchColumn()) $err[] = 'Selected category does not exist.';
    }
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $d['price'])) $err[] = 'Price must be a valid non-negative amount (max 2 decimals).';
    if (!preg_match('/^\d{1,9}$/', $d['stock_quantity'])) $err[] = 'Stock quantity must be a whole number and cannot be negative.';
    return [$d, $err];
}

function validate_customer(PDO $pdo, array $in, $id = 0) {
    $d = [
        'name'    => trim($in['name'] ?? ''),
        'email'   => trim($in['email'] ?? ''),
        'phone'   => trim($in['phone'] ?? ''),
        'address' => trim($in['address'] ?? ''),
    ];
    $err = [];
    if ($d['name'] === '') $err[] = 'Full name is required.';
    elseif (mb_strlen($d['name']) > 100) $err[] = 'Name must be at most 100 characters.';
    if ($d['email'] === '') {
        $err[] = 'Email address is required.';
    } elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 150) {
        $err[] = 'Please enter a valid email address.';
    } else {
        $s = $pdo->prepare('SELECT COUNT(*) FROM customers WHERE email = ? AND customer_id <> ?');
        $s->execute([$d['email'], $id]);
        if ($s->fetchColumn()) $err[] = 'This email address is already registered to another customer.';
    }
    if ($d['phone'] !== '' && !preg_match('/^[0-9+\-\s]{7,15}$/', $d['phone'])) $err[] = 'Phone must be 7-15 characters (digits, +, - or spaces).';
    if (mb_strlen($d['address']) > 1000) $err[] = 'Address is too long.';
    return [$d, $err];
}

function validate_category(PDO $pdo, array $in, $id = 0) {
    $d = ['category_name' => trim($in['category_name'] ?? '')];
    $err = [];
    if ($d['category_name'] === '') {
        $err[] = 'Category name is required.';
    } elseif (mb_strlen($d['category_name']) > 100) {
        $err[] = 'Category name must be at most 100 characters.';
    } else {
        $s = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE category_name = ? AND category_id <> ?');
        $s->execute([$d['category_name'], $id]);
        if ($s->fetchColumn()) $err[] = 'A category with this name already exists.';
    }
    return [$d, $err];
}

/* ---------- Queries used by pages and AJAX ---------- */
function fetch_products(PDO $pdo, $q = '', $cat = 0) {
    // INNER JOIN products -> categories, WHERE + LIKE for search, ORDER BY newest first
    $sql = 'SELECT p.product_id, p.product_name, p.description, p.price, p.stock_quantity, p.created_at, c.category_name
            FROM products p INNER JOIN categories c ON p.category_id = c.category_id WHERE 1=1';
    $params = [];
    if ($q !== '')  { $sql .= ' AND p.product_name LIKE ?'; $params[] = '%' . $q . '%'; }
    if ($cat > 0)   { $sql .= ' AND p.category_id = ?';     $params[] = $cat; }
    $sql .= ' ORDER BY p.product_id DESC';
    $st = $pdo->prepare($sql); $st->execute($params);
    return $st->fetchAll();
}

function fetch_customers(PDO $pdo, $q = '') {
    $sql = 'SELECT customer_id, name, email, phone, address FROM customers';
    $params = [];
    if ($q !== '') { $sql .= ' WHERE name LIKE ? OR email LIKE ?'; $params = ['%' . $q . '%', '%' . $q . '%']; }
    $sql .= ' ORDER BY customer_id DESC';
    $st = $pdo->prepare($sql); $st->execute($params);
    return $st->fetchAll();
}

/* ---------- Table row renderers ---------- */
function delete_form($action, $idName, $id, $label) {
    return '<form method="post" action="' . e($action) . '" class="d-inline js-delete" data-name="' . e($label) . '">'
         . csrf_field() . '<input type="hidden" name="' . e($idName) . '" value="' . (int)$id . '">'
         . '<button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button></form>';
}

function product_rows(array $rows) {
    if (!$rows) return '<tr><td colspan="7" class="text-center text-muted py-4">No products found.</td></tr>';
    $o = '';
    foreach ($rows as $r) {
        $stockClass = $r['stock_quantity'] == 0 ? 'danger' : ($r['stock_quantity'] < 10 ? 'warning' : 'success');
        $desc = mb_strlen($r['description'] ?? '') > 60 ? mb_substr($r['description'], 0, 60) . '…' : ($r['description'] ?? '');
        $o .= '<tr><td>#' . (int)$r['product_id'] . '</td>'
            . '<td><div class="fw-semibold">' . e($r['product_name']) . '</div><div class="small text-muted">' . e($desc) . '</div></td>'
            . '<td><span class="badge badge-soft">' . e($r['category_name']) . '</span></td>'
            . '<td>₹' . number_format($r['price'], 2) . '</td>'
            . '<td><span class="badge text-bg-' . $stockClass . '">' . (int)$r['stock_quantity'] . '</span></td>'
            . '<td class="text-nowrap">' . e(date('d M Y', strtotime($r['created_at']))) . '</td>'
            . '<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="edit.php?id=' . (int)$r['product_id'] . '" title="Edit"><i class="bi bi-pencil"></i></a> '
            . delete_form('delete.php', 'product_id', $r['product_id'], $r['product_name']) . '</td></tr>';
    }
    return $o;
}

function customer_rows(array $rows) {
    if (!$rows) return '<tr><td colspan="6" class="text-center text-muted py-4">No customers found.</td></tr>';
    $o = '';
    foreach ($rows as $r) {
        $o .= '<tr><td>#' . (int)$r['customer_id'] . '</td>'
            . '<td class="fw-semibold">' . e($r['name']) . '</td>'
            . '<td>' . e($r['email']) . '</td>'
            . '<td class="text-nowrap">' . e($r['phone']) . '</td>'
            . '<td class="small text-muted">' . e($r['address']) . '</td>'
            . '<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="edit.php?id=' . (int)$r['customer_id'] . '" title="Edit"><i class="bi bi-pencil"></i></a> '
            . delete_form('delete.php', 'customer_id', $r['customer_id'], $r['name']) . '</td></tr>';
    }
    return $o;
}
