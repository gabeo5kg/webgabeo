<?php
  $cfg    = require __DIR__ . '/../../../config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
?>

<h1 style="margin:10px 0;">🧾 Acc đã mua</h1>

<?php if (empty($items)): ?>
  <div style="padding:14px;border-radius:8px;background:#0f172a;color:#9ca3af">
    Chưa có đơn hàng nào được ghi nhận.
  </div>
<?php else: ?>

  <table cellspacing="0" cellpadding="10" style="width:100%;background:#0b1220;color:#e5e7eb;border-radius:8px;overflow:hidden">
    <thead style="background:#111827">
      <tr>
        <th align="left">Đơn</th>
        <th align="left">Thời gian</th>
        <th align="left">Loại</th>
        <th align="left">Username</th>
        <th align="left">Password</th>
        <th align="left">Ghi chú</th>
        <th align="right">Giá</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($items as $it): ?>
      <tr style="border-top:1px solid #1f2937">
        <td>#<?= (int)$it['order_id'] ?></td>
        <td><?= htmlspecialchars($it['ordered_at']) ?></td>
        <td><?= strtoupper(htmlspecialchars($it['product'] ?? '')) ?></td>
        <td style="font-family:monospace"><?= htmlspecialchars($it['username'] ?? '') ?></td>
        <td style="font-family:monospace">
          <?= htmlspecialchars($it['password'] ?? '') ?>
        </td>
        <td><?= htmlspecialchars($it['note'] ?? '') ?></td>
        <td align="right"><?= number_format((int)$it['price']) ?> ₫</td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

<?php endif; ?>
