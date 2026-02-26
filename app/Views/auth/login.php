<?php
  $cfg = require __DIR__ . '/../../../config/config.php';
  $public = rtrim($cfg['app']['base_url'], '/') . '/public';
?>
<div class="auth-container">
  <div class="auth-box">
    <h2>Đăng nhập</h2>

    <form method="post" action="<?= $public ?>/auth/login">
      <input type="text" name="username" placeholder="Email hoặc Username" required>
      <input type="password" name="password" placeholder="Mật khẩu" required>

      <button type="submit" class="btn-login">🔐 Đăng nhập</button>
    </form>

    <a href="<?= $public ?>/auth/register" class="register-link">
      ❄️ Chưa có tài khoản? Đăng ký
    </a>
  </div>
</div>
