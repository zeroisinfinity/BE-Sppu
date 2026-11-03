<?php

$pageTitle = $pageTitle ?? 'COVIDCare | Learn, prevent, care';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');


?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Clear, practical information about COVID-19, prevention, and community feedback.">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/validation.js" defer></script>
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="index.php"><span class="brand-mark">+</span> COVID<span>Care</span></a>
    <nav aria-label="Main navigation">
      <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
      <a class="<?= $currentPage === 'about.php' ? 'active' : '' ?>" href="about.php">About</a>
      <a class="<?= $currentPage === 'prevention.php' ? 'active' : '' ?>" href="prevention.php">Prevention</a>

    </nav>
  </div>
</header>
<main>
  <?php if (is_array($flashMessage)): ?>
    <div class="container"><div class="alert <?= e((string) ($flashMessage['type'] ?? 'info')) ?>" role="status"><?= e((string) ($flashMessage['message'] ?? '')) ?></div></div>
  <?php endif; ?>
