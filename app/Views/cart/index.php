<?php
  $cfg    = require dirname(__DIR__, 3) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
  $cart   = $cart ?? [];
  $total  = $total ?? 0;
?>

<h1 style="margin:10px 0 16px;">🛒 Giỏ hàng</h1>

<?php if (empty($cart)): ?>
  <div style="background:#fff;border:1px solid #eee;border-radius:12px;padding:16px">
    Giỏ hàng trống. <a class="icon-btn" href="<?= $public ?>/products">⬅️ Tiếp tục mua</a>
  </div>
<?php else: ?>
  <div style="overflow:auto;border:1px solid #eee;border-radius:12px;margin-bottom:14px">
    <table style="width:100%;border-collapse:collapse;min-width:720px;">
      <thead style="background:#f8fafc;">
        <tr>
          <th style="text-align:left;padding:12px;">Loại</th>
          <th style="text-align:left;padding:12px;">Username</th>
          <th style="text-align:left;padding:12px;">Ghi chú</th>
          <th style="text-align:right;padding:12px;">Giá (₫)</th>
          <th style="width:120px;padding:12px;"></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($cart as $it): ?>
        <tr style="border-top:1px solid #eee;">
          <td style="padding:12px;"><?= strtoupper(htmlspecialchars($it['product'])) ?></td>
          <td style="padding:12px;"><?= htmlspecialchars($it['username']) ?></td>
          <td style="padding:12px;"><?= htmlspecialchars($it['note']) ?></td>
          <td style="padding:12px;text-align:right;"><?= number_format($it['price']) ?></td>
          <td style="padding:12px;">
            <form method="post" action="<?= $public ?>/cart/remove">
              <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
              <button class="icon-btn" style="background:#f87171;color:#fff;width:100%">🗑 Xoá</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
    <a class="icon-btn" href="<?= $public ?>/products">⬅️ Tiếp tục mua</a>
    <div style="display:flex;align-items:center;gap:14px">
      <div style="font-weight:700;">Tổng: <?= number_format($total) ?> ₫</div>
      <form method="post" action="<?= $public ?>/cart/checkout" style="display:inline">
      <button class="icon-btn" style="background:#10b981;color:#fff">🧾 Thanh toán (demo)</button>
      </form>
    </div>
  </div>
<?php endif; ?>
