<?php /* set $title dan $nav (array label=>url) sebelum include */ ?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Aplikasi') ?></title>
<link rel="stylesheet" href="<?= BASE_SHARED ?>/assets/css/style.css">
<script src="<?= BASE_SHARED ?>/assets/js/app.js"></script>
</head><body>
<header class="topbar">
  <strong><?= e($title ?? 'Aplikasi') ?></strong>
  <button class="burger" onclick="document.querySelector('.nav').classList.toggle('open')">☰</button>
  <nav class="nav">
    <?php foreach (($nav ?? []) as $label => $url): ?><a href="<?= e($url) ?>"><?= e($label) ?></a><?php endforeach; ?>
    <?php if (function_exists('user') && user()): ?><a href="logout.php">Keluar (<?= e(user()['nama']) ?>)</a><?php endif; ?>
  </nav>
</header>
<main class="container">
