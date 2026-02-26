<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Response;
use App\Core\Auth;

class WalletController extends Controller
{
    private function baseUrl(): string {
        $cfg = require __DIR__ . '/../../config/config.php';
        return rtrim($cfg['app']['base_url'], '/');
    }

    public function index() {
        if (!Auth::check()) return Response::redirect($this->baseUrl().'/auth/login');

        $uid = (int)Auth::id();
        $pdo = Database::pdo();

        $user = $pdo->prepare("SELECT id, username, email, balance FROM users WHERE id=?");
        $user->execute([$uid]);
        $user = $user->fetch();

        $log = $pdo->prepare("
          SELECT id, amount, status, note, created_at, approved_at
          FROM topups WHERE user_id=? ORDER BY id DESC LIMIT 50
        ");
        $log->execute([$uid]);
        $topups = $log->fetchAll();

        $this->view('wallet/index', [
            'title'  => 'Ví của tôi',
            'user'   => $user,
            'topups' => $topups
        ]);
    }

    /** Người dùng gửi yêu cầu nạp (vào pending) */
    public function requestTopup() {
        if (!Auth::check()) return Response::redirect($this->baseUrl().'/auth/login');

        $uid = (int)Auth::id();
        $amount = (float)($_POST['amount'] ?? 0);
        $note   = trim($_POST['note'] ?? '');

        if ($amount <= 0) return Response::redirect($this->baseUrl().'/wallet');

        $st = Database::pdo()->prepare("
          INSERT INTO topups (user_id, amount, status, note, created_at)
          VALUES (?, ?, 'pending', ?, NOW())
        ");
        $st->execute([$uid, $amount, $note]);

        return Response::redirect($this->baseUrl().'/wallet');
    }
}
