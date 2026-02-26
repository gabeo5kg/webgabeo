<?php
namespace App\Models;
use App\Core\Database;

class Account {
  public static function createMany(array $rows): int {
    // rows: mỗi phần tử = ['product','username','password','note']
    $pdo = Database::pdo();
    $stmt = $pdo->prepare("INSERT INTO accounts(product,username,password,note) VALUES(?,?,?,?)");
    $count = 0;
    foreach ($rows as $r) {
      if (empty($r['username']) || empty($r['password'])) continue;
      $stmt->execute([
        $r['product'] ?? null,
        $r['username'],
        $r['password'],
        $r['note'] ?? null
      ]);
      $count++;
    }
    return $count;
  }

  public static function all(): array {
    $st = Database::pdo()->query("SELECT id,product,username,password,note,status,created_at FROM accounts ORDER BY id DESC");
    return $st->fetchAll();
  }
}
