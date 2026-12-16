<?php
require_once __DIR__ . '/functions.php';
$pageTitle  = $pageTitle  ?? 'DataCart';
$active     = $active     ?? '';
$showSearch = $showSearch ?? false;
$searchHint = $searchHint ?? 'Search…';
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | DataCart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
<?php include __DIR__ . '/sidebar.php'; ?>
<main class="flex-grow-1 main-area">
  <header class="topbar">
    <button class="btn btn-light d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Menu"><i class="bi bi-list"></i></button>
    <h1 class="page-title"><?= e($pageTitle) ?></h1>
    <?php if ($showSearch): ?>
      <div class="search-wrap ms-auto"><i class="bi bi-search"></i>
        <input type="search" id="searchBox" class="form-control" placeholder="<?= e($searchHint) ?>" autocomplete="off"></div>
    <?php endif; ?>
    <span class="admin-label <?= $showSearch ? '' : 'ms-auto' ?>"><i class="bi bi-person-circle me-1"></i>Admin</span>
  </header>
  <div class="content">
  <?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible auto-hide" role="alert"><?= e($flash['msg']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
  <?php endif; ?>
