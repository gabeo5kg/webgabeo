<?php $price = (int)($prices['petsmart'] ?? 20000); ?>

<?php foreach ($rows as $row): ?>
  <div class="card">
    <div class="meta">PETSMART</div>
    <div class="title"><?= htmlspecialchars($row['username']) ?></div>
    <div class="desc"><?= htmlspecialchars($row['note'] ?? '') ?></div>

    <div class="price" style="margin:6px 0;font-weight:600">
      <?= number_format($price) ?> ₫
    </div>

    <form method="post" action="<?= $base ?>/cart/add">
      <input type="hidden" name="product"  value="petsmart">
      <input type="hidden" name="username" value="<?= htmlspecialchars($row['username']) ?>">
      <input type="hidden" name="note"     value="<?= htmlspecialchars($row['note'] ?? '') ?>">
      <button class="btn-buy">Mua ngay</button>
    </form>
  </div>
<?php endforeach; ?>
