<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Auth;
use App\Core\Response;
use PDO;
use Exception;

class TopupsController extends Controller
{
    /** Helper: base URL */
    private function baseUrl(): string
    {
        $cfg = require __DIR__ . '/../../../config/config.php';
        return rtrim($cfg['app']['base_url'], '/');
    }

    /** Helper: chỉ cho admin */
    private function guardAdmin(): void
    {
        if (!Auth::isAdmin()) {
            Response::redirect($this->baseUrl() . '/');
            exit;
        }
    }

    public function index()
    {
        $this->guardAdmin();

        $pdo = \App\Core\Database::pdo();

        // chỉ lấy các trạng thái hợp lệ
        $status = $_GET['status'] ?? 'pending';
        $allowed = ['pending','approved','rejected','all'];
        if (!in_array($status, $allowed, true)) {
            $status = 'pending';
        }

        if ($status === 'all') {
            $sql = "SELECT t.*, u.username, u.email
                    FROM topups t
                LEFT JOIN users u ON u.id = t.user_id
                ORDER BY t.created_at DESC";
            $stmt = $pdo->query($sql);
        } else {
            $sql = "SELECT t.*, u.username, u.email
                    FROM topups t
                LEFT JOIN users u ON u.id = t.user_id
                    WHERE t.status = ?
                ORDER BY t.created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$status]);
        }
        $topups = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/topups/index', [
            'title'  => 'Quản lý Nạp tiền',
            'topups' => $topups,
            'status' => $status,
        ], 'layouts/admin');
    }


    public function approve()
    {
        $this->guardAdmin();
        $base = $this->baseUrl();

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) return \App\Core\Response::redirect($base . '/admin/topups?status=pending');

        $pdo = \App\Core\Database::pdo();
        $stmt = $pdo->prepare("SELECT * FROM topups WHERE id = ?");
        $stmt->execute([$id]);
        $topup = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$topup || $topup['status'] !== 'pending') {
            return \App\Core\Response::redirect($base . '/admin/topups?status=pending');
        }

        try {
            $pdo->beginTransaction();
            $pdo->prepare("UPDATE topups SET status='approved', approved_by=?, approved_at=NOW() WHERE id=? AND status='pending'")
                ->execute([\App\Core\Auth::id(), $id]);
            $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?")
                ->execute([$topup['amount'], $topup['user_id']]);
            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
        }

        return \App\Core\Response::redirect($base . '/admin/topups?status=pending');
    }

    public function reject()
    {
        $this->guardAdmin();
        $base = $this->baseUrl();

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) return \App\Core\Response::redirect($base . '/admin/topups?status=pending');

        $pdo = \App\Core\Database::pdo();
        $pdo->prepare("UPDATE topups SET status='rejected', approved_by=?, approved_at=NOW() WHERE id=? AND status='pending'")
            ->execute([\App\Core\Auth::id(), $id]);

        return \App\Core\Response::redirect($base . '/admin/topups?status=pending');
    }

}
