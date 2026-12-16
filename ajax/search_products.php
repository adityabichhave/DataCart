<?php
// Returns only the <tr> rows; used for live search AND category filter (jQuery AJAX).
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: text/html; charset=utf-8');
try {
    echo product_rows(fetch_products($pdo, trim($_GET['q'] ?? ''), (int)($_GET['category'] ?? 0)));
} catch (PDOException $ex) {
    http_response_code(500);
    echo '<tr><td colspan="7" class="text-danger text-center">Database error.</td></tr>';
}
