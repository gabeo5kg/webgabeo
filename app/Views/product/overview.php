<?php
  $cfg    = require dirname(__DIR__, 3) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
?>

<h1 style="margin:10px 0 18px;">Tất cả gói acc</h1>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px">

  <!-- CARD PETSMART -->
  <div style="background:#fff;border:1px solid #eee;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.06)">
    <div style="aspect-ratio:16/9;background:#f6f7fb;display:flex;align-items:center;justify-content:center">
      <img src="<?= $public ?>/assets/img/petsmart.jpg"
           alt="Petsmart" style="max-width:100%;max-height:100%;object-fit:cover">
    </div>
    <div style="padding:16px">
      <h2 style="margin:0 0 8px;">🐾 PETSMART</h2>
      <p style="margin:0 0 14px;color:#6b7280">Acc có lịch sử/điểm — sẵn sàng checkout</p>
      <a class="icon-btn" href="<?= $public ?>/products/petsmart">Xem tất cả Petsmart</a>
    </div>
  </div>

  <!-- CARD REI -->
  <div style="background:#fff;border:1px solid #eee;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.06)">
    <div style="aspect-ratio:16/9;background:#f6f7fb;display:flex;align-items:center;justify-content:center">
      <img src="<?= $public ?>/assets/img/rei.jpg"
           alt="REI" style="max-width:100%;max-height:100%;object-fit:cover">
    </div>
    <div style="padding:16px">
      <h2 style="margin:0 0 8px;">⛰️ REI</h2>
      <p style="margin:0 0 14px;color:#6b7280">Acc uy tín — dùng test/đặt hàng</p>
      <a class="icon-btn" href="<?= $public ?>/products/rei">Xem tất cả REI</a>
    </div>
  </div>

</div>
