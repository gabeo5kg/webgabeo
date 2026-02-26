<?php
  $cfg    = require dirname(__DIR__, 3) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
  $need   = (float)($need ?? 0);
  $total  = (float)($total ?? 0);
  $has    = (float)($has ?? 0);
?>
<h1 style="margin:10px 0 12px;">⚠️ Không đủ số dư</h1>
<p>Tổng đơn: <b><?= number_format($total) ?> ₫</b>, số dư hiện tại: <b><?= number_format($has) ?> ₫</b>.</p>
<p>Anh cần nạp thêm tối thiểu <b><?= number_format($need) ?> ₫</b> để hoàn tất.</p>
<div style="display:flex;gap:10px;margin-top:12px">
  <a class="icon-btn" href="<?= $base ?>/wallet">💳 Nạp tiền ngay</a>
  <a class="icon-btn" href="<?= $base ?>/cart">⬅️ Quay lại giỏ</a>
</div>
