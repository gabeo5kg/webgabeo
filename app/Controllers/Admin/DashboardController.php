<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Auth;

class DashboardController extends Controller
{
    private function baseUrl(): string {
        $cfg = require __DIR__ . '/../../../config/config.php';
        return rtrim($cfg['app']['base_url'], '/');
    }

    private function guardAdmin(): void {
        if (!Auth::isAdmin()) {
            \App\Core\Response::redirect($this->baseUrl() . '/');
            exit;
        }
    }

    public function index()
    {
        $this->guardAdmin();

        $pdo = Database::pdo();

        // các số liệu mock hoặc tính toán thực tế (tùy anh đã có)
        $usersCount   = (int)($pdo->query("SELECT COUNT(*) c FROM users")->fetch()['c'] ?? 0);
        $ordersToday  = 57;          // demo
        $revenue      = 12450000;    // demo
        $pendingCount = (int)($pdo->query("SELECT COUNT(*) c FROM topups WHERE status='pending'")->fetch()['c'] ?? 0);

        // Lấy 10 yêu cầu nạp tiền đang chờ để duyệt nhanh
        $stmt = $pdo->prepare("
            SELECT t.*, u.username, u.email
            FROM topups t
            LEFT JOIN users u ON u.id = t.user_id
            WHERE t.status='pending'
            ORDER BY t.created_at ASC
            LIMIT 10
        ");
        $stmt->execute();
        $pendingTopups = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/dashboard', [
            'title'         => 'Bảng điều khiển',
            'usersCount'    => $usersCount,
            'ordersToday'   => $ordersToday,
            'revenue'       => $revenue,
            'pendingCount'  => $pendingCount,
            'pendingTopups' => $pendingTopups,
        ], 'layouts/admin');
    }
}
