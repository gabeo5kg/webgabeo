<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class HomeController extends Controller
{
    /** Trang chủ */
    public function index()
    {
        $this->view('home/index', ['title' => 'Home']);
    }

    /** Lấy giá hiện tại từ bảng products */
    private function currentPrices(): array
    {
        $pdo = Database::pdo();

        $petsmart = (int)($pdo->query("
            SELECT price FROM products
            WHERE name LIKE 'Petsmart%' ORDER BY id LIMIT 1
        ")->fetchColumn() ?: 20000);

        $rei = (int)($pdo->query("
            SELECT price FROM products
            WHERE name LIKE 'REI%' ORDER BY id LIMIT 1
        ")->fetchColumn() ?: 30000);

        return ['petsmart' => $petsmart, 'rei' => $rei];
    }

    /** Trang tổng hợp sản phẩm/gói */
    public function products()
    {
        $pdo     = Database::pdo();
        $prices  = $this->currentPrices();

        $countPetsmart = (int)$pdo->query("
            SELECT COUNT(*) FROM accounts
            WHERE product='petsmart' AND status='available'
        ")->fetchColumn();

        $countRei = (int)$pdo->query("
            SELECT COUNT(*) FROM accounts
            WHERE product='rei' AND status='available'
        ")->fetchColumn();

        $this->view('product/list', [
            'title'  => 'Sản phẩm',
            'prices' => $prices,
            'counts' => [
                'petsmart' => $countPetsmart,
                'rei'      => $countRei,
            ],
        ]);
    }

    /** Danh sách acc Petsmart */
    public function petsmart()
    {
        $pdo    = Database::pdo();
        $prices = $this->currentPrices();

        $rows = $pdo->query("
            SELECT id, username, note
            FROM accounts
            WHERE product='petsmart' AND status='available'
            ORDER BY id DESC
        ")->fetchAll();

        $this->view('product/petsmart', [
            'title'  => 'Gói acc Petsmart',
            'rows'   => $rows,
            'prices' => $prices,
        ]);
    }

    /** Danh sách acc REI */
    public function rei()
    {
        $pdo    = Database::pdo();
        $prices = $this->currentPrices();

        $rows = $pdo->query("
            SELECT id, username, note
            FROM accounts
            WHERE product='rei' AND status='available'
            ORDER BY id DESC
        ")->fetchAll();

        $this->view('product/rei', [
            'title'  => 'Gói acc REI',
            'rows'   => $rows,
            'prices' => $prices,
        ]);
    }
}
