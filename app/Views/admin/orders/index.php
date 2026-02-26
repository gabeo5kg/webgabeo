<?php
  $cfg    = require dirname(__DIR__, 4) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';

  $q      = $q ?? '';
  $status = $status ?? '';
?>
<h2 style="margin:0 0 12px;">📦 Đơn hàng</h2>

<form method="get" action="<?= $public ?>/admin/orders"
      style="display:flex; gap:10px; align-items:center; margin-bottom:12px;">
  <select name="status" style="padding:8px 10px; border-radius:10px; border:1px solid #1f2a44; background:#0b1220; color:#cbd5e1;">
    <option value="">— Tất cả trạng thái —</option>
    <option value="pending"   <?= $status==='pending'?'selected':'' ?>>Chờ xử lý</option>
    <option value="paid"      <?= $status==='paid'?'selected':''    ?>>Đã thanh toán</option>
    <option value="delivered" <?= $status==='delivered'?'selected':'' ?>>Đã cấp acc</option>
    <option value="cancelled" <?= $status==='cancelled'?'selected':'' ?>>Đã hủy</option>
  </select>

  <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Tìm theo ID đơn / user_id"
         style="padding:8px 12px; min-width:260px; border-radius:10px; border:1px solid #1f2a44; background:#0b1220; color:#e2e8f0;">
  <button class="icon-btn" type="submit">🔎 Lọc</button>
  <a class="icon-btn" href="<?= $public ?>/admin/orders">↺ Xoá lọc</a>
</form>

<div style="overflow:auto; border:1px solid #1f2a44; border-radius:12px;">
  <table style="width:100%; border-collapse:collapse; min-width:820px;">
    <thead style="background:#1f2a44; color:#e2e8f0;">
      <tr>
        <th style="text-align:left; padding:10px;">ID</th>
        <th style="text-align:left; padding:10px;">User ID</th>
        <th style="text-align:left; padding:10px;">Số item</th>
        <th style="text-align:left; padding:10px;">Tổng (₫)</th>
        <th style="text-align:left; padding:10px;">Trạng thái</th>
        <th style="text-align:left; padding:10px;">Tạo lúc</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($rows)): ?>
        <tr><td colspan="6" style="padding:12px; color:#93a4c2;">Chưa có đơn hàng.</td></tr>
      <?php else: ?>
        <?php foreach ($rows as $r): ?>
          <tr style="border-top:1px solid #1f2a44;">
            <td style="padding:10px;"><?= $r['id'] ?></td>
            <td style="padding:10px;"><?= $r['user_id'] ?></td>
            <td style="padding:10px;"><?= $r['items'] ?></td>
            <td style="padding:10px;"><?= number_format($r['total']) ?></td>
            <td style="padding:10px;">
              <?php
                $map = ['pending'=>'Chờ xử lý','paid'=>'Đã thanh toán','delivered'=>'Đã cấp acc','cancelled'=>'Đã hủy'];
                echo htmlspecialchars($map[$r['status']] ?? $r['status']);
              ?>
            </td>
            <td style="padding:10px;"><?= htmlspecialchars($r['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
