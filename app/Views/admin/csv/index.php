<?php
  $cfg    = require dirname(__DIR__, 4) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
?>
<h2 style="margin:0 0 10px;">📤 Nhập / Xuất CSV kho acc</h2>
<?php if (!empty($flash)): ?>
  <div style="background:#1f2a44;border:1px solid #2c3e68;border-radius:10px;padding:10px;margin:10px 0;color:#dbeafe;">
    <?= htmlspecialchars($flash) ?>
  </div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;align-items:start;">
  <section style="background:#121a2d;border:1px solid #1f2a44;border-radius:14px;padding:16px;">
    <h3 style="margin:0 0 10px;">Nhập CSV</h3>
    <form method="post" action="<?= $public ?>/admin/csv/import" enctype="multipart/form-data">
      <input type="file" name="csv" accept=".csv,text/csv" required
             style="display:block;margin-bottom:10px;color:#e2e8f0;">
      <button class="icon-btn" type="submit">⬆️ Tải lên & Nhập</button>
    </form>
    <p style="color:#93a4c2;margin-top:12px;line-height:1.6">
      Hỗ trợ 2 định dạng header:
      <br>• <code>username,password,note</code>
      <br>• <code>product,username,password,note</code> (ví dụ: petsmart / rei)
    </p>
    <details style="margin-top:10px;color:#cbd5e1">
      <summary>Ví dụ file CSV</summary>
      <pre style="white-space:pre-wrap;background:#0b1220;border:1px solid #1f2a44;border-radius:10px;padding:10px;margin-top:8px;color:#93a4c2;">
username,password,note
pet123@gmail.com,Abc@123,Có đơn #58
rei_user@yahoo.com,Test@321,Acc dùng 1 lần
      </pre>
      <pre style="white-space:pre-wrap;background:#0b1220;border:1px solid #1f2a44;border-radius:10px;padding:10px;margin-top:8px;color:#93a4c2;">
product,username,password,note
petsmart,petvip01@gmail.com,123456,Acc Petsmart VIP
rei,rei_pro@yahoo.com,Qwe@456,REI Premium
      </pre>
    </details>
  </section>

  <section style="background:#121a2d;border:1px solid #1f2a44;border-radius:14px;padding:16px;">
    <h3 style="margin:0 0 10px;">Xuất CSV</h3>
    <p style="color:#93a4c2">Tải toàn bộ kho acc hiện có trong hệ thống về file CSV.</p>
    <a class="icon-btn" href="<?= $public ?>/admin/csv/export">⬇️ Tải về CSV</a>
  </section>
</div>
