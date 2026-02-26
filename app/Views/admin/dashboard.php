<?php
  $cfg    = require dirname(__DIR__, 3) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';

  // các biến đã bơm từ controller:
  // $usersCount, $ordersToday, $revenue, $pendingCount, $pendingTopups
?>

<!-- ... phần header/số liệu tóm tắt của anh ... -->

<?php if (!empty($pendingTopups)): ?>
  <div style="margin-top:24px;padding:16px;background:#0f172a;border-radius:12px;border:1px solid #1f2937">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
      <h3 style="margin:0;color:#fff;font-size:18px">💳 Yêu cầu nạp tiền chờ duyệt (<?= (int)$pendingCount ?>)</h3>
      <a href="<?= $base ?>/admin/topups?status=pending"
         style="background:#facc15;color:#111;padding:8px 12px;border-radius:8px;text-decoration:none">
        Xem tất cả
      </a>
    </div>

    <table cellspacing="0" cellpadding="10" style="width:100%;background:#0b1220;color:#e5e7eb;border-radius:8px;overflow:hidden">
      <thead style="background:#111827">
        <tr>
          <th align="left">ID</th>
          <th align="left">Người dùng</th>
          <th align="right">Số tiền</th>
          <th align="left">Ghi chú</th>
          <th align="left">Thời gian</th>
          <th align="center">Thao tác</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($pendingTopups as $t): ?>
        <tr style="border-top:1px solid #1f2937">
          <td><?= (int)$t['id'] ?></td>
          <td><?= htmlspecialchars($t['username'] ?: $t['email'] ?: 'user') ?></td>
          <td align="right"><?= number_format((float)$t['amount'], 0, ',', '.') ?> ₫</td>
          <td><?= htmlspecialchars($t['note'] ?? '') ?></td>
          <td><?= htmlspecialchars($t['created_at']) ?></td>
          <td align="center">
            <a href="<?= $base ?>/admin/topups/approve?id=<?= (int)$t['id'] ?>"
               style="background:#22c55e;color:#fff;padding:6px 10px;border-radius:6px;text-decoration:none;margin-right:6px">
              Duyệt
            </a>
            <a href="<?= $base ?>/admin/topups/reject?id=<?= (int)$t['id'] ?>"
               style="background:#ef4444;color:#fff;padding:6px 10px;border-radius:6px;text-decoration:none">
              Từ chối
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <div style="margin-top:24px;color:#9ca3af">✅ Không có yêu cầu nạp tiền nào đang chờ.</div>
<?php endif; ?>
