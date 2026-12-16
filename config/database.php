<?php
// Local XAMPP defaults. Change only if your MySQL username/password differ.
$DB_HOST = getenv('DC_DB_HOST') ?: 'localhost';
$DB_NAME = 'datacart_db';
$DB_USER = getenv('DC_DB_USER') ?: 'root';
$DB_PASS = getenv('DC_DB_PASS') ?: '';

// Auto-detect the URL folder (e.g. /datacart) so links work wherever the folder is placed.
$__root = str_replace('\\', '/', (string)realpath(__DIR__ . '/..'));
$__doc  = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
define('BASE_URL', ($__doc !== '' && strpos($__root, $__doc) === 0) ? rtrim(substr($__root, strlen($__doc)), '/') : '/datacart');

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('<div style="font-family:sans-serif;max-width:560px;margin:60px auto;padding:24px;border:1px solid #fca5a5;background:#fef2f2;border-radius:12px">
        <h3>Database connection failed</h3>
        <p>Make sure <b>MySQL is running</b> in XAMPP and that <b>datacart_db</b> has been imported (see README.md).</p></div>');
}
