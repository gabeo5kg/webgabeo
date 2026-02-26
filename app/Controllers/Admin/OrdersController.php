<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Response;
use App\Core\Database;

class OrdersController extends Controller
{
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

    /** ✅ Trang danh sách đơn hàng */
    public function index() {
        $ctx = $this->guard(); if (!$ctx) return;

        $status = trim($_GET['status'] ?? '');
        $q      = trim($_GET['q'] ?? '');

        $sql = "SELECT o.id, o.user_id, o.total, o.status, o.created_at,
                       (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS items
                FROM orders o
                WHERE 1=1";
        $params = [];

        if ($status !== '') {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }
        if ($q !== '') {
            $sql .= " AND (o.id = ? OR o.user_id = ?)";
            $params[] = (int)$q;
            $params[] = (int)$q;
        }
        $sql .= " ORDER BY o.id DESC";

        $st = Database::pdo()->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll();

        $this->view('admin/orders/index', [
            'title'  => 'Đơn hàng',
            'rows'   => $rows,
            'q'      => $q,
            'status' => $status
        ], 'layouts/admin');
    }
}
