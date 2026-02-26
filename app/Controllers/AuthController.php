<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller {
  /** Trang login */
  public function login(){
    $this->view('auth/login', [
      'title' => 'Đăng nhập',
      'flash' => Session::flash('auth_error')
    ]);
  }

  /** Xử lý login */
  public function handleLogin(){
    $cfg    = require __DIR__ . '/../../config/config.php';
    $base   = rtrim($cfg['app']['base_url'], '/');   // http://localhost/shopgabeo
    $public = $base . '/public';                     // http://localhost/shopgabeo/public

    // Hỗ trợ cả name="username" lẫn name="login"
    $login    = $_POST['username'] ?? ($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$login || !$password || !Auth::attempt($login, $password)) {
      Session::flash('auth_error', 'Sai tài khoản hoặc mật khẩu.');
      return Response::redirect($public . '/auth/login');
    }
    return Response::redirect($public . '/'); // về trang chủ dưới /public
  }

  /** Trang register */
  public function register(){
    $this->view('auth/register', [
      'title' => 'Đăng ký',
      'flash' => Session::flash('auth_error')
    ]);
  }

  /** Xử lý register */
  public function handleRegister(){
    $cfg    = require __DIR__ . '/../../config/config.php';
    $base   = rtrim($cfg['app']['base_url'], '/');
    $public = $base . '/public';

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $pw       = $_POST['password'] ?? '';
    $cf       = $_POST['password_confirmation'] ?? '';

    if (!$name || (!$email && !$username) || !$pw || $pw !== $cf) {
      Session::flash('auth_error', 'Vui lòng nhập đầy đủ thông tin và xác nhận mật khẩu.');
      return Response::redirect($public . '/auth/register');
    }

    // Tuỳ chọn: kiểm tra trùng (nếu Model có các hàm này)
    if (method_exists(User::class, 'emailExists') && $email && User::emailExists($email)) {
      Session::flash('auth_error', 'Email đã tồn tại.');
      return Response::redirect($public . '/auth/register');
    }
    if (method_exists(User::class, 'usernameExists') && $username && User::usernameExists($username)) {
      Session::flash('auth_error', 'Username đã tồn tại.');
      return Response::redirect($public . '/auth/register');
    }

    $id = User::create([
      'name'          => $name,
      'email'         => $email ?: null,
      'username'      => $username ?: null,
      'password_hash' => password_hash($pw, PASSWORD_DEFAULT),
      'role'          => 'user'
    ]);

    Auth::login($id);
    return Response::redirect($public . '/');
  }

  /** Đăng xuất */
  public function logout(){
    $cfg    = require __DIR__ . '/../../config/config.php';
    $base   = rtrim($cfg['app']['base_url'], '/');
    $public = $base . '/public';

    Auth::logout();
    return Response::redirect($public . '/');
  }
}
