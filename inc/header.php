<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/csrf.php';

$config = require __DIR__ . '/config.php';
$siteName = $config['site']['name'] ?? 'AudioWave';
$search = trim($_GET['q'] ?? '');
$cartCount = cart_count();
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <meta name="csrf-token" content="<?php echo h(csrf_token()); ?>"/>
  <title><?php echo h($siteName); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo h(base_url('assets/css/styles.css')); ?>"/>
  <script defer src="<?php echo h(base_url('assets/js/app.js')); ?>"></script>
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?php echo h(base_url('index.php')); ?>">
    <img src="<?php echo h(base_url('assets/img/ui/logo.svg')); ?>" alt="logo" width="32" height="32"/>
    <span><?php echo h($siteName); ?></span>
  </a>

  <form class="search" action="<?php echo h(base_url('catalog.php')); ?>" method="get">
    <input type="text" name="q" placeholder="Пошук навушників..." value="<?php echo h($search); ?>"/>
    <button type="submit" class="btn primary" aria-label="Пошук">
      <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
    </button>
  </form>

  <nav class="nav">
    <a href="<?php echo h(base_url('catalog.php')); ?>">
      <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
      Каталог
    </a>
    <a href="<?php echo h(base_url('about.php')); ?>">Про нас</a>

    <a href="<?php echo h(base_url('cart.php')); ?>" class="pill">
      <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
      Кошик<?php echo $cartCount ? ' <span class="chip">'.$cartCount.'</span>' : ''; ?>
    </a>

    <?php if (is_admin()): ?>
      <a href="<?php echo h(base_url('admin/dashboard.php')); ?>" class="pill">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h7v7H3z"/><path d="M14 3h7v7h-7z"/><path d="M14 14h7v7h-7z"/><path d="M3 14h7v7H3z"/></svg>
        Адмін панель
      </a>
      <a href="<?php echo h(base_url('logout.php')); ?>">Вийти</a>
    <?php elseif (is_customer()): ?>
      <a href="<?php echo h(base_url('account.php')); ?>" class="pill">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Кабінет
      </a>
      <a href="<?php echo h(base_url('logout.php')); ?>">Вийти</a>
    <?php else: ?>
      <a href="<?php echo h(base_url('login.php')); ?>" class="pill">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
        Увійти
      </a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
