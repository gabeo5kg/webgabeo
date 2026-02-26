<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Auth;
use App\Core\Response;
use PDO;

class ProductsController extends Controller
{
    private function baseUrl(): string {
        $cfg = require __DIR__ . '/../../../config/config.php';
        return rtrim($cfg['app']['base_url'], '/');
    }

    private function guardAdmin(): void {
        if (!Auth::isAdmin()) {
            Response::redirect($this->baseUrl() . '/');
            exit;
        }
    }

    public function index()
    {
        $this->guardAdmin();
        $pdo   = Database::pdo();
        $rows  = $pdo->query("SELECT id,name,price FROM products ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/products/index', [
            'title'    => 'Quản lý Sản phẩm / Gói acc',
            'products' => $rows,
        ], 'layouts/admin');
    }

    // ✅ HÀM NÀY LÀ NGUYÊN NHÂN THIẾU
    public function updatePrice()
    {
        $this->guardAdmin();
        $base = $this->baseUrl();

        // Lấy dữ liệu POST
        $id    = (int)($_POST['id'] ?? 0);
        $price = (int)($_POST['price'] ?? 0);

        if ($id <= 0 || $price < 0) {
            return Response::redirect($base . '/admin/products');
        }

        $pdo = Database::pdo();
        $stmt = $pdo->prepare("UPDATE products SET price = ? WHERE id = ?");
        $stmt->execute([$price, $id]);

        return Response::redirect($base . '/admin/products');
    }
}
