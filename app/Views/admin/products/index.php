<?php
  $cfg    = require dirname(__DIR__, 4) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
?>

<h1>🛒 Quản lý Sản phẩm / Gói acc</h1>

<table cellspacing="0" cellpadding="10" style="width:100%;background:#0b1220;color:#e5e7eb;border-radius:8px;overflow:hidden">
  <thead style="background:#111827">
    <tr>
      <th align="left" style="width:80px">ID</th>
      <th align="left">Tên gói</th>
      <th align="right" style="width:240px">Giá (đ)</th>
      <th align="center" style="width:160px">Thao tác</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($products as $p): ?>
    <tr style="border-top:1px solid #1f2937">
      <td><?= (int)$p['id'] ?></td>
      <td><?= htmlspecialchars($p['name']) ?></td>
      <td align="right">
        <form action="<?= $base ?>/admin/products/update-price" method="post" style="display:flex;gap:8px;justify-content:flex-end">
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <input type="number" name="price" min="0" step="1000"
                 value="<?= (int)$p['price'] ?>"
                 style="width:140px;background:#0f172a;border:1px solid #1f2937;border-radius:6px;color:#e5e7eb;padding:6px 8px;text-align:right">
      </td>
      <td align="center">
          <button type="submit"
                  style="background:#facc15;color:#111;padding:6px 12px;border-radius:8px;border:none;cursor:pointer">
            Lưu
          </button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
