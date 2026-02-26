<?php
namespace App\Core;

use App\Models\User;

class Auth {
  const KEY = 'auth_user_id';

  public static function id(){ return Session::get(self::KEY); }
  public static function user(){ $id=self::id(); return $id? User::find($id): null; }
  public static function check(): bool { return (bool) self::id(); }
  public static function isAdmin(): bool { $u=self::user(); return $u && ($u['role']??'user')==='admin'; }

  public static function attempt(string $login, string $password): bool {
    $u = User::findByEmailOrUsername($login);
    if(!$u || !password_verify($password, $u['password_hash'])) return false;
    Session::set(self::KEY, (int)$u['id']);
    return true;
  }

  public static function login(int $userId){ Session::set(self::KEY, $userId); }
  public static function logout(){ Session::forget(self::KEY); }
}
