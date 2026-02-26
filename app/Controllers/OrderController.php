<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Response;
use App\Core\Auth;
use PDO;

class OrderController extends Controller
{
    private function baseUrl(): string {
        $cfg = require __DIR__ . '/../../config/config.php';
        return rtrim($cfg['app']['base_url'], '/');
    }

    /** Danh sách acc đã mua (của user đang đăng nhập) */
    public function my()
    {
        $base = $this->baseUrl();
        $uid  = Auth::id();
        if (!$uid) {
            return Response::redirect($base . '/auth/login');
        }

        $pdo = Database::pdo();
        // Lấy các order đã thanh toán/delivered + join account để lấy user/pass
        $sql = "
            SELECT 
                o.id         AS order_id,
                o.created_at AS ordered_at,
                oi.id        AS order_item_id,
                oi.price,
                a.product,
                a.username,
                a.password,
                a.note
            FROM orders o
            JOIN order_items oi ON oi.order_id = o.id
            LEFT JOIN accounts a ON a.id = oi.account_id
            WHERE o.user_id = ? AND o.status IN ('paid','delivered')
            ORDER BY o.created_at DESC, oi.id DESC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$uid]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('orders/my', [
            'title' => 'Acc đã mua',
            'items' => $items
        ], 'layouts/main');
    }
}
