<?php
  $cfg    = require dirname(__DIR__, 3) . '/config/config.php';
  $base   = rtrim($cfg['app']['base_url'], '/');
  $public = $base . '/public';
  $user   = $user ?? ['balance'=>0];
  $topups = $topups ?? [];
?>
<h1 style="margin:10px 0 14px;">💳 Ví của tôi</h1>

<div style="display:flex;gap:16px;flex-wrap:wrap">
  <div style="flex:1;min-width:320px;background:#fff;border:1px solid #eee;border-radius:12px;padding:16px">
    <h3 style="margin:0 0 10px;">Số dư hiện tại</h3>
    <div style="font-size:28px;font-weight:800;"><?= number_format($user['balance'] ?? 0) ?> ₫</div>
    <hr>
    <form method="post" action="<?= $base ?>/wallet/topup">
      <label>Số tiền muốn nạp</label>
      <input name="amount" type="number" step="1000" min="0" required
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;margin:6px 0 10px">
      <input name="note" type="text" placeholder="Ghi chú (tuỳ chọn)"
             style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;margin-bottom:10px">
      <button class="icon-btn">📨 Gửi yêu cầu nạp</button>
      <p style="color:#6b7280;margin-top:8px">Yêu cầu sẽ ở trạng thái <b>chờ duyệt</b>. Admin sẽ cộng tiền khi duyệt.</p>
    </form>
  </div>

  <div style="flex:2;min-width:400px;background:#fff;border:1px solid #eee;border-radius:12px;padding:16px">
    <h3 style="margin:0 0 10px;">Lịch sử nạp</h3>
    <div style="overflow:auto">
      <table style="width:100%;border-collapse:collapse;min-width:600px">
        <thead style="background:#f8fafc">
          <tr>
            <th style="text-align:left;padding:10px">Thời gian</th>
            <th style="text-align:right;padding:10px">Số tiền</th>
            <th style="text-align:left;padding:10px">Trạng thái</th>
            <th style="text-align:left;padding:10px">Ghi chú</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($topups as $t): ?>
            <tr style="border-top:1px solid #eee">
              <td style="padding:10px"><?= htmlspecialchars($t['created_at']) ?></td>
              <td style="padding:10px;text-align:right"><?= number_format($t['amount']) ?> ₫</td>
              <td style="padding:10px">
                <?php if ($t['status']==='approved'): ?>
                  <span style="color:#16a34a;font-weight:600">Đã duyệt</span>
                <?php elseif ($t['status']==='rejected'): ?>
                  <span style="color:#ef4444;font-weight:600">Từ chối</span>
                <?php else: ?>
                  <span style="color:#ca8a04;font-weight:600">Đang chờ</span>
                <?php endif; ?>
              </td>
              <td style="padding:10px"><?= htmlspecialchars($t['note'] ?? '') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
