<?php

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Student Record Management System';
$activePage = $activePage ?? '';
$flashMessage = pullFlashMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= escapeOutput($pageTitle) ?> | Student Record Management System</title>
  <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <nav class="navbar navbar-expand-sm navbar-dark app-navbar">
    <div class="container">
      <a class="navbar-brand" href="index.php">Student Records</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNavigation">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link<?= $activePage === 'records' ? ' active' : '' ?>" href="index.php">All Students</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $activePage === 'create' ? ' active' : '' ?>" href="create.php">Add Student</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <?php if ($flashMessage !== null) : ?>
      <div class="alert alert-<?= escapeOutput($flashMessage['type']) ?> alert-dismissible fade show" role="alert">
        <?= escapeOutput($flashMessage['text']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
