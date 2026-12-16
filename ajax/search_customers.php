<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: text/html; charset=utf-8');
try {
    echo customer_rows(fetch_customers($pdo, trim($_GET['q'] ?? '')));
} catch (PDOException $ex) {
    http_response_code(500);
    echo '<tr><td colspan="6" class="text-danger text-center">Database error.</td></tr>';
}
