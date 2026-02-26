<?php
  $cfg    = require dirname(__DIR__, 4) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
  $status = $status ?? 'pending';
?>

<div style="margin:10px 0;">
  <a href="<?= $base ?>/admin/topups?status=pending"
     style="margin-right:8px;<?= $status==='pending'?'font-weight:700;text-decoration:underline;':'' ?>">⏳ Đang chờ</a>
  <a href="<?= $base ?>/admin/topups?status=approved"
     style="margin-right:8px;<?= $status==='approved'?'font-weight:700;text-decoration:underline;':'' ?>">✅ Đã duyệt</a>
  <a href="<?= $base ?>/admin/topups?status=rejected"
     style="margin-right:8px;<?= $status==='rejected'?'font-weight:700;text-decoration:underline;':'' ?>">❌ Từ chối</a>
  <a href="<?= $base ?>/admin/topups?status=all"
     style="<?= $status==='all'?'font-weight:700;text-decoration:underline;':'' ?>">📄 Tất cả</a>
</div>
<h1>💳 Quản lý yêu cầu nạp tiền</h1>

<table border="1" cellspacing="0" cellpadding="8" style="width:100%;background:#fff">
  <thead style="background:#f1f5f9">
    <tr>
      <th>ID</th>
      <th>Người dùng</th>
      <th>Số tiền</th>
      <th>Trạng thái</th>
      <th>Ghi chú</th>
      <th>Thời gian</th>
      <th>Duyệt</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($topups as $t): ?>
    <tr>
      <td><?= $t['id'] ?></td>
      <td><?= htmlspecialchars($t['username'] ?? '') ?></td>
      <td><?= number_format($item['price']) ?> ₫</td>
      <td>
        <?php if($t['status']==='pending'): ?>
          <span style="color:orange">⏳ Chờ duyệt</span>
        <?php elseif($t['status']==='approved'): ?>
          <span style="color:green">✅ Đã duyệt</span>
        <?php else: ?>
          <span style="color:red">❌ Từ chối</span>
        <?php endif; ?>
      </td>
      <td><?= htmlspecialchars($t['note'] ?? '') ?></td>
      <td><?= $t['created_at'] ?></td>
      <td>
        <?php if($t['status']==='pending'): ?>
          <a href="<?= $base ?>/admin/topups/approve?id=<?= $t['id'] ?>"
             style="background:green;color:#fff;padding:4px 8px;border-radius:4px;text-decoration:none;">
            Duyệt
          </a>
          <a href="<?= $base ?>/admin/topups/reject?id=<?= $t['id'] ?>"
             style="background:red;color:#fff;padding:4px 8px;border-radius:4px;text-decoration:none;">
            Từ chối
        </a>
        <?php else: ?>
          —
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
