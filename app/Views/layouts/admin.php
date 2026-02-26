<?php
  $cfg    = require __DIR__ . '/../../../config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($title)? $title.' • Admin' : 'Admin' ?></title>
  <link rel="stylesheet" href="<?= $public ?>/assets/css/app.css">
  <style>
    body{ background:#0f172a; color:#e2e8f0; }
    .admin-shell{ display:grid; grid-template-columns: 260px 1fr; min-height:100vh; }
    .admin-aside{
      background:#0b1220; border-right:1px solid #1f2a44; padding:16px;
      position:sticky; top:0; height:100vh;
    }
    .admin-aside .brand{ display:block; font-weight:800; font-size:20px; margin-bottom:16px; color:#fff; text-decoration:none;}
    .admin-menu a{
      display:block; padding:10px 12px; border-radius:10px; color:#cbd5e1; text-decoration:none;
      margin-bottom:6px; transition:.2s;
    }
    .admin-menu a:hover{ background:#172036; color:#fff; }
    .admin-top{
      background:#0b1220; border-bottom:1px solid #1f2a44; padding:10px 16px; display:flex; align-items:center; justify-content:space-between;
      position:sticky; top:0; z-index:5;
    }
    .admin-main{ padding:20px; }
    .kpi-grid{ display:grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap:14px; margin-top:14px; }
    .kpi{ background:#121a2d; border:1px solid #1f2a44; border-radius:14px; padding:14px; }
    .kpi .v{ font-size:22px; font-weight:800; color:#fff; }
    .kpi .l{ font-size:12px; color:#93a4c2; }

    @media (max-width: 1024px){
      .admin-shell{ grid-template-columns: 1fr; }
      .admin-aside{ position:relative; height:auto; display:flex; gap:8px; align-items:center; }
      .admin-menu{ display:flex; gap:6px; overflow:auto; }
      .kpi-grid{ grid-template-columns: repeat(2, minmax(0,1fr)); }
    }
  </style>
</head>
<body>
  <div class="admin-shell">
    <aside class="admin-aside">
      <a href="<?= $public ?>/admin" class="brand">Gabeo • Admin</a>
      <nav class="admin-menu">
        <a href="<?= $public ?>/admin/dashboard">📊 Dashboard</a>
        <a href="<?= $public ?>/admin/products">🛒 Sản phẩm / Gói acc</a>
        <a href="<?= $public ?>/admin/accounts">🔐 Kho acc cụ thể</a>
        <a href="<?= $public ?>/admin/orders">📦 Đơn hàng</a>
        <a href="<?= $public ?>/admin/csv">📤 Nhập / Xuất CSV</a> 
      </nav>
    </aside>

    <section>
      <div class="admin-top">
        <div>👑 Khu quản trị</div>
        <div>
          <a class="icon-btn" href="<?= $public ?>/">↩ Về trang bán hàng</a>
        </div>
      </div>
      <main class="admin-main">
        <?= $content ?? '' ?>
      </main>
    </section>
  </div>
  <script src="<?= $public ?>/assets/js/app.js"></script>
</body>
</html>
