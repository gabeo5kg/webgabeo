<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class ProductController extends Controller
{
    public function index() {
        // Không cần query acc ở overview
        $this->view('product/overview', [
            'title' => 'Sản phẩm',
        ]);
    }
    
    public function updatePrice()
    {
        $this->guardAdmin();
        $base = $this->baseUrl();

        $id    = (int)($_POST['id'] ?? 0);
        $price = (int)($_POST['price'] ?? 0);

        if ($id <= 0 || $price < 0) {
            return Response::redirect($base . '/admin/products');
        }

        $pdo = Database::pdo();
        $stmt = $pdo->prepare("UPDATE products SET price=? WHERE id=?");
        $stmt->execute([$price, $id]);

        return Response::redirect($base . '/admin/products');
    }
    
    public function petsmart() {
        $this->view('product/list', [
            'title'   => 'Petsmart',
            'heading' => 'Gói acc Petsmart',
            'items'   => $this->fetchAccounts('petsmart'),
        ]);
    }

    public function rei() {
        $this->view('product/list', [
            'title'   => 'REI',
            'heading' => 'Gói acc REI',
            'items'   => $this->fetchAccounts('rei'),
        ]);
    }

    /** Lấy danh sách acc còn hàng theo loại (hoặc tất cả) */
    private function fetchAccounts(?string $product = null): array {
        $pdo = Database::pdo();
        if ($product) {
            $st = $pdo->prepare("SELECT id,product,username,password,note,created_at
                                 FROM accounts
                                 WHERE status='available' AND product = ?
                                 ORDER BY id DESC LIMIT 100");
            $st->execute([$product]);
        } else {
            $st = $pdo->query("SELECT id,product,username,password,note,created_at
                               FROM accounts
                               WHERE status='available'
                               ORDER BY id DESC LIMIT 100");
        }
        return $st->fetchAll();
    }
}
