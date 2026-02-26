<?php $base = (require __DIR__ . '/../../../config/config.php')['app']['base_url']; ?>

<section class="hero">
  <div class="img">
    <div class="fbi-warning"></div>
  </div>
</section>


<h2 class="section-title">Danh mục nổi bật</h2>
<div class="grid">
  <article class="card">
    <a href="<?= $base ?>/products/petsmart"><div class="thumb" style="background-image:url('<?= $base ?>/public/assets/img/petsmart.jpg');"></div></a>
    <div class="body">
      <h3 class="title">Petsmart</h3>
      <p class="muted">Acc có lịch sử/điểm – sẵn sàng checkout</p>
      <div class="actions">
        <a class="btn" href="<?= $base ?>/products/petsmart">Xem acc Petsmart</a>
      </div>
    </div>
  </article>

  <article class="card">
    <a href="<?= $base ?>/products/rei"><div class="thumb" style="background-image:url('<?= $base ?>/public/assets/img/rei.jpg');"></div></a>
    <div class="body">
      <h3 class="title">REI</h3>
      <p class="muted">Acc uy tín – dùng test/đặt hàng</p>
      <div class="actions">
        <a class="btn" href="<?= $base ?>/products/rei">Xem acc REI</a>
      </div>
    </div>
  </article>
</div>
