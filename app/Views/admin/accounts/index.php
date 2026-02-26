<?php
  $cfg    = require dirname(__DIR__, 4) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
?>
<h2 style="margin:0 0 12px;">🔐 Kho acc cụ thể</h2>

<form method="get" action="<?= $public ?>/admin/accounts"
      style="display:flex; gap:10px; align-items:center; margin-bottom:12px;">
  <select name="product" style="padding:8px 10px; border-radius:10px; border:1px solid #1f2a44; background:#0b1220; color:#cbd5e1;">
    <option value="">— Tất cả loại —</option>
    <option value="petsmart" <?= $product==='petsmart'?'selected':'' ?>>Petsmart</option>
    <option value="rei" <?= $product==='rei'?'selected':'' ?>>REI</option>
  </select>

  <select name="status" style="padding:8px 10px; border-radius:10px; border:1px solid #1f2a44; background:#0b1220; color:#cbd5e1;">
    <option value="">— Tất cả trạng thái —</option>
    <option value="available" <?= $status==='available'?'selected':'' ?>>Còn hàng</option>
    <option value="reserved" <?= $status==='reserved'?'selected':'' ?>>Đã giữ</option>
    <option value="sold" <?= $status==='sold'?'selected':'' ?>>Đã bán</option>
  </select>

  <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Tìm username / ghi chú"
         style="padding:8px 12px; min-width:280px; border-radius:10px; border:1px solid #1f2a44; background:#0b1220; color:#e2e8f0;">
  <button class="icon-btn" type="submit">🔎 Lọc</button>
  <a class="icon-btn" href="<?= $public ?>/admin/accounts">↺ Xoá lọc</a>
</form>

<div style="overflow:auto; border:1px solid #1f2a44; border-radius:12px;">
  <table style="width:100%; border-collapse:collapse; min-width:900px;">
    <thead style="background:#1f2a44; color:#e2e8f0;">
      <tr>
        <th style="text-align:left; padding:10px;">ID</th>
        <th style="text-align:left; padding:10px;">Loại</th>
        <th style="text-align:left; padding:10px;">Username</th>
        <th style="text-align:left; padding:10px;">Password</th>
        <th style="text-align:left; padding:10px;">Ghi chú</th>
        <th style="text-align:left; padding:10px;">Trạng thái</th>
        <th style="text-align:left; padding:10px;">Tạo lúc</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($rows)): ?>
        <tr><td colspan="7" style="padding:12px; color:#93a4c2;">Chưa có dữ liệu.</td></tr>
      <?php else: ?>
        <?php foreach ($rows as $r): ?>
          <tr style="border-top:1px solid #1f2a44;">
            <td style="padding:10px;"><?= $r['id'] ?></td>
            <td style="padding:10px;"><?= htmlspecialchars($r['product'] ?? '') ?></td>
            <td style="padding:10px;"><?= htmlspecialchars($r['username']) ?></td>
            <td style="padding:10px;"><?= htmlspecialchars($r['password']) ?></td>
            <td style="padding:10px;"><?= htmlspecialchars($r['note'] ?? '') ?></td>
            <td style="padding:10px;">
              <?php
                $map = ['available'=>'Còn hàng','reserved'=>'Đã giữ','sold'=>'Đã bán'];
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
