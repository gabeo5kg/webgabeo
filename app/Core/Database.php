<?php
namespace App\Core;

class Database {
  private static ?\PDO $pdo = null;

  public static function pdo(): \PDO {
    if (!self::$pdo) {
      $cfg = require __DIR__ . '/../../config/config.php';
      $db = $cfg['db'];
      $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset={$db['charset']}";
      self::$pdo = new \PDO($dsn, $db['user'], $db['pass'], [
        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
      ]);
    }
    return self::$pdo;
  }

  /** Tạo bảng & seed admin nếu chưa có */
  public static function migrate(): void {
    $pdo = self::pdo();

    // 🧩 1️⃣ Kiểm tra xem bảng users có chưa — nếu chưa thì tạo
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(191),
        email VARCHAR(191),
        username VARCHAR(191),
        password_hash VARCHAR(255),
        role ENUM('user','admin') NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // 🧩 2️⃣ Thêm cột balance nếu chưa tồn tại
    $colExists = $pdo->query("SHOW COLUMNS FROM users LIKE 'balance'")->fetch();
    if (!$colExists) {
      $pdo->exec("ALTER TABLE users ADD COLUMN balance DECIMAL(12,2) NOT NULL DEFAULT 0");
      $pdo->exec("ALTER TABLE users ADD INDEX idx_users_balance (balance)");
    }

    // 🧩 3️⃣ Bảng accounts (kho acc)
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS accounts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product VARCHAR(50) NULL,              -- petsmart / rei
        username VARCHAR(191) NOT NULL,
        password VARCHAR(191) NOT NULL,
        note VARCHAR(255) NULL,
        status ENUM('available','reserved','sold') NOT NULL DEFAULT 'available',
        order_id INT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // 🧩 4️⃣ Bảng orders (đơn hàng)
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        total INT NOT NULL DEFAULT 0,
        status ENUM('pending','paid','delivered','cancelled') NOT NULL DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // 🧩 5️⃣ Bảng order_items (chi tiết đơn)
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product VARCHAR(50) NULL,
        account_id INT NULL,
        price INT NOT NULL DEFAULT 0,
        status ENUM('pending','delivered','cancelled') NOT NULL DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // 🧩 6️⃣ Bảng topups (nạp tiền)
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS topups (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        user_id     INT NOT NULL,
        amount      DECIMAL(12,2) NOT NULL,
        status      ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
        note        VARCHAR(255) DEFAULT NULL,
        approved_by INT DEFAULT NULL,
        created_at  DATETIME NOT NULL,
        approved_at DATETIME DEFAULT NULL,
        INDEX idx_topups_user (user_id),
        INDEX idx_topups_status (status),
        CONSTRAINT fk_topups_user FOREIGN KEY (user_id) REFERENCES users(id)
          ON DELETE CASCADE
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    $pdo->exec("
      CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(191) NOT NULL,
        price INT NOT NULL DEFAULT 0
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    // Seed sản phẩm mặc định nếu bảng đang trống
    $cnt = (int)$pdo->query("SELECT COUNT(*) c FROM products")->fetch()['c'];
    if ($cnt === 0) {
        $stmt = $pdo->prepare("INSERT INTO products(name, price) VALUES (?, ?), (?, ?)");
        $stmt->execute([
            'Petsmart Basic', 10000,
            'REI Premium',    25000,
        ]);
    }

    // 🧩 7️⃣ Seed admin mặc định
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute(['gabeo5kg']);
    if (!$stmt->fetch()) {
      $hash = password_hash('Phong12345@', PASSWORD_DEFAULT);
      $pdo->prepare("INSERT INTO users (name,email,username,password_hash,role,balance)
                     VALUES (?,?,?,?,?,?)")
          ->execute(['Admin Gabeo','admin@example.com','gabeo5kg',$hash,'admin',999999]);
    }
  }
}
