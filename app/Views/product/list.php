<?php
  $cfg    = require dirname(__DIR__, 3) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
  $heading = $heading ?? 'Sản phẩm';
  $items   = $items   ?? [];
?>
<h1 style="margin:10px 0 16px;"><?= htmlspecialchars($heading) ?></h1>

<?php if (empty($items)): ?>
  <div style="background:#fff;border:1px solid #eee;border-radius:12px;padding:16px">
    Chưa có acc còn hàng cho mục này.
  </div>
<?php else: ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px">
    <?php foreach ($items as $it): ?>
      <div style="background:#fff;border:1px solid #eee;border-radius:14px;padding:14px;">
        <div style="font-size:13px;color:#6b7280;margin-bottom:6px">
          <?= htmlspecialchars(strtoupper($it['product'] ?? '')) ?>
        </div>
        <div style="font-weight:700;margin-bottom:6px">
          <?= htmlspecialchars($it['username']) ?>
        </div>
        <div style="font-size:13px;color:#6b7280;margin-bottom:10px">
          <?= htmlspecialchars($it['note'] ?? '') ?>
        </div>
        <form method="post" action="<?= $base ?>/cart/add" style="margin:0">
          <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
          <button class="icon-btn" type="submit">Mua ngay</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
