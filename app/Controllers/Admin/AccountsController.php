<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Response;
use App\Core\Database;

class AccountsController extends Controller {

  private function guard() {
    $cfg    = require __DIR__ . '/../../../config/config.php';
    $base   = rtrim($cfg['app']['base_url'], '/');
    $public = $base . '/public';
    if (!Auth::check() || !Auth::isAdmin()) {
      Response::redirect($public . '/');
      return false;
    }
    return ['base'=>$base, 'public'=>$public];
  }

  /** Trang liệt kê kho acc */
  public function index() {
    $ctx = $this->guard(); if (!$ctx) return;

    $q       = trim($_GET['q'] ?? '');
    $product = trim($_GET['product'] ?? '');
    $status  = trim($_GET['status'] ?? '');

    // Build query đơn giản
    $sql = "SELECT id, product, username, password, note, status, created_at
            FROM accounts WHERE 1=1";
    $params = [];

    if ($product !== '') {
      $sql .= " AND product = ?";
      $params[] = $product;
    }
    if ($status !== '') {
      $sql .= " AND status = ?";
      $params[] = $status;
    }
    if ($q !== '') {
      $sql .= " AND (username LIKE ? OR note LIKE ?)";
      $params[] = '%'.$q.'%';
      $params[] = '%'.$q.'%';
    }
    $sql .= " ORDER BY id DESC";

    $st = Database::pdo()->prepare($sql);
    $st->execute($params);
    $rows = $st->fetchAll();

    $this->view('admin/accounts/index', [
      'title'   => 'Kho acc cụ thể',
      'rows'    => $rows,
      'q'       => $q,
      'product' => $product,
      'status'  => $status,
    ], 'layouts/admin');
  }
}
