<?php
  $cfg = require __DIR__ . '/../../../config/config.php';
  $public = rtrim($cfg['app']['base_url'], '/') . '/public';
?>
<div class="auth-container">
  <div class="auth-box">
    <h2>Đăng ký tài khoản</h2>

    <form method="post" action="<?= $public ?>/auth/register">
      <input type="text" name="name" placeholder="Họ và tên" required>
      <input type="email" name="email" placeholder="Email (hoặc để trống nếu dùng username)">
      <input type="text" name="username" placeholder="Username (tuỳ chọn)">
      <input type="password" name="password" placeholder="Mật khẩu" required>
      <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu" required>

      <button type="submit" class="btn-login">📝 Đăng ký</button>
    </form>

    <a href="<?= $public ?>/auth/login" class="register-link">
      🔑 Đã có tài khoản? Đăng nhập
    </a>
  </div>
</div>
