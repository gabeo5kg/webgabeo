<?php
namespace App\Models;
use App\Core\Database;

class User {
  public static function find(int $id){
    $st = Database::pdo()->prepare("SELECT * FROM users WHERE id=?");
    $st->execute([$id]); return $st->fetch();
  }
  public static function findByEmailOrUsername(string $login){
    $st = Database::pdo()->prepare("SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1");
    $st->execute([$login, $login]); return $st->fetch();
  }
  public static function emailExists(string $email): bool {
    $st = Database::pdo()->prepare("SELECT id FROM users WHERE email=?");
    $st->execute([$email]); return (bool)$st->fetch();
  }
  public static function usernameExists(string $u): bool {
    $st = Database::pdo()->prepare("SELECT id FROM users WHERE username=?");
    $st->execute([$u]); return (bool)$st->fetch();
  }
  public static function create(array $data): int {
    $st = Database::pdo()->prepare(
      "INSERT INTO users(name,email,username,password_hash,role) VALUES(:name,:email,:username,:password_hash,:role)"
    );
    $st->execute([
      ':name'=>$data['name'],
      ':email'=>$data['email'] ?? null,
      ':username'=>$data['username'] ?? null,
      ':password_hash'=>$data['password_hash'],
      ':role'=>$data['role'] ?? 'user'
    ]);
    return (int) Database::pdo()->lastInsertId();
  }
}
