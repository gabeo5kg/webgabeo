<?php $base = (require __DIR__.'/../../../config/config.php')['app']['base_url']; ?>
<section class="hero" style="margin-top:12px">
  <div class="img" style="background-image:url('<?= $base ?>/public/assets/img/<?= $slug ?? 'cover' ?>.jpg');"></div>
  <div class="overlay">
    <h1 class="title"><?= htmlspecialchars($title ?? 'Danh mục') ?></h1>
    <p class="subtitle">Chọn gói phù hợp, thêm vào giỏ & thanh toán nhanh.</p>
  </div>
</section>

<div class="grid">
<?php foreach(($items ?? []) as $p): ?>
  <article class="card">
    <div class="thumb" style="background-image:linear-gradient(0deg,rgba(0,0,0,.02),rgba(0,0,0,.02)),url('<?= $base ?>/public/assets/img/<?= $slug ?>.jpg');"></div>
    <div class="body">
      <h3 class="title"><?= htmlspecialchars($p['name']) ?></h3>
      <p class="muted"><?= htmlspecialchars($p['desc']) ?></p>
      <div class="actions">
        <a class="btn" href="#">Thêm vào giỏ</a>
        <a class="btn" href="#">Chi tiết</a>
      </div>
    </div>
  </article>
<?php endforeach; ?>
</div>
