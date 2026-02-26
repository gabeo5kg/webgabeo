<?php
  $cfg    = require __DIR__ . '/../../../config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');   // http://localhost/shopgabeo
  $public = $base . '/public';                     // http://localhost/shopgabeo/public

  // Lấy user đang đăng nhập (không dùng "use" trong view)
  $user = class_exists('\App\Core\Auth') ? \App\Core\Auth::user() : null;
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($title) ? $title : ($cfg['app']['name'] ?? 'Gabeo Shopacc') ?></title>
  <!-- Asset luôn dùng $public -->
  <link rel="stylesheet" href="<?= $public ?>/assets/css/app.css">
</head>
<body>

<div class="promo">UY TÍN TẠO NÊN THƯƠNG HIỆU • NHANH TAY MUA HÀNG ĐỂ ĐƯỢC ƯU ĐÃI TỪ GABEO+</div>

<!-- Hiệu ứng Noel -->
<div id="snow"></div>

<!-- Hai ông già Noel nhún ở 2 bên (asset => $public) -->
<img src="<?= $public ?>/assets/img/santa.png" class="noel-santa left" alt="Santa Left">
<img src="<?= $public ?>/assets/img/santa.png" class="noel-santa right" alt="Santa Right">

<header class="topbar">
  <div class="container nav">

    <!-- Logo + Noel -->
    <div class="brand-wrap">
      <!-- Hộp quà Noel (bên trái chữ) -->
      <div class="gift-card">
        <div class="gift">
          <div class="gift-top"></div>
          <div class="rib v"></div>
          <div class="rib h"></div>
        </div>
      </div>

      <!-- Logo chính (route => $base) -->
      <a class="brand brand--highlight" href="<?= $base ?>/">
        <?= htmlspecialchars($cfg['app']['name'] ?? 'Gabeo Shopacc') ?>
      </a>

      <!-- Người tuyết (bên phải chữ) -->
      <div class="snowman-card">
        <div class="snowman">
          <div class="hat"></div>
          <div class="head">
            <div class="eye l"></div>
            <div class="eye r"></div>
            <div class="nose"></div>
          </div>
          <div class="body"></div>
          <div class="scarf"></div>
        </div>
      </div>
    </div>

    <!-- Menu (route => $base) -->
    <nav class="menu">
      <a href="<?= $base ?>/">TRANG CHỦ</a>
      <a href="<?= $base ?>/products">SẢN PHẨM</a>
      <!-- Nếu muốn hiện luôn 2 mục con:
      <a href="<?= $base ?>/products/petsmart">PETSMART</a>
      <a href="<?= $base ?>/products/rei">REI</a>
      -->
    </nav>

    <!-- Nút vào admin -->
    <?php if (\App\Core\Auth::isAdmin()): ?>
      <a class="icon-btn" style="margin-left:10px;background:#38bdf8;border-color:#0ea5e9"
         href="<?= $base ?>/admin">🛠️ QUẢN TRỊ</a>
    <?php endif; ?>

    <!-- Cụm search + action -->
    <div class="search">
      <input type="search" placeholder="Tìm kiếm">

      <?php if(!$user): ?>
        <!-- Chưa đăng nhập -->
        <a class="icon-btn" href="<?= $base ?>/cart">🛒 Giỏ</a>
        <a class="icon-btn" href="<?= $base ?>/auth/login">👤 Đăng nhập</a>
        <a class="icon-btn" href="<?= $base ?>/auth/register">📝 Đăng ký</a>
      <?php else: ?>
        <!-- Đã đăng nhập -->
        <?php $balance = (float)($user['balance'] ?? 0); ?>
        <span class="icon-btn" style="background:#4ade80;color:#fff">
          👋 Xin chào <?= htmlspecialchars($user['username'] ?? $user['email'] ?? 'User') ?>
        </span>
        <a class="icon-btn" href="<?= $base ?>/wallet">💳 Ví: <?= number_format($balance) ?> ₫</a>
        <?php $cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
        <a class="icon-btn" href="<?= $base ?>/cart">🛒 Giỏ<?= $cartCount ? " ({$cartCount})" : '' ?></a>

        <!-- ✅ Acc đã mua: chỉ hiện khi đã đăng nhập -->
        <a class="icon-btn" href="<?= $base ?>/orders/my">🧾 Acc đã mua</a>

        <a class="icon-btn" style="background:#f87171;color:#fff" href="<?= $base ?>/auth/logout">🚪 Đăng xuất</a>
      <?php endif; ?>
    </div>

  </div>
</header>

<main><div class="container">
  <?= $content ?? '' ?>
</div></main>

<footer><div class="container">© <?= date('Y') ?> <?= htmlspecialchars($cfg['app']['name'] ?? 'Gabeo Shopacc') ?></div></footer>

<!-- JS asset (dùng $public) -->
<script src="<?= $public ?>/assets/js/app.js"></script>
</body>

<!-- ==== Hai ảnh góc trái ==== -->
<div class="corner-avatars">
  <img src="<?= $public ?>/assets/img/avatar1.jpg" alt="Avatar 1" class="circle-avatar">
  <img src="<?= $public ?>/assets/img/avatar2.jpg" alt="Avatar 2" class="circle-avatar">
</div>

</html>
