<?php
  $cfg    = require dirname(__DIR__, 3) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
  $items  = $items ?? [];
  $total  = $total ?? 0;
  $orderId = $orderId ?? 0;
?>
<h1 style="margin:10px 0 12px;">🎉 Thanh toán thành công</h1>
<p>Đơn hàng #<?= (int)$orderId ?> đã được tạo. Dưới đây là thông tin các acc:</p>

<div style="overflow:auto;border:1px solid #eee;border-radius:12px;margin:12px 0">
  <table style="width:100%;border-collapse:collapse;min-width:720px;">
    <thead style="background:#f8fafc;">
      <tr>
        <th style="text-align:left;padding:12px;">Loại</th>
        <th style="text-align:left;padding:12px;">Username</th>
        <th style="text-align:left;padding:12px;">Ghi chú</th>
        <th style="text-align:right;padding:12px;">Giá (₫)</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): ?>
      <tr style="border-top:1px solid #eee;">
        <td style="padding:12px;"><?= strtoupper(htmlspecialchars($it['product'])) ?></td>
        <td style="padding:12px;"><?= htmlspecialchars($it['username']) ?></td>
        <td style="padding:12px;"><?= htmlspecialchars($it['note']) ?></td>
        <td style="padding:12px;text-align:right;"><?= number_format($it['price']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
  <a class="icon-btn" href="<?= $public ?>/products">⬅️ Tiếp tục mua</a>
  <div style="font-weight:700;">Tổng: <?= number_format($total) ?> ₫</div>
</div>
