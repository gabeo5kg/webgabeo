<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Response;
use App\Core\Auth;

class CartController extends Controller
{
    private function baseUrl(): string {
        $cfg  = require __DIR__ . '/../../config/config.php';
        return rtrim($cfg['app']['base_url'], '/');
    }

    /**
     * Lấy GIÁ HIỆN TẠI từ bảng products theo loại gói (petsmart / rei).
     * Nếu chưa có trong DB sẽ trả về fallback 20k/30k.
     */
    private function priceOf(string $product): int {
        $pdo = Database::pdo();
        $product = strtolower($product);

        if ($product === 'petsmart') {
            $stmt = $pdo->query("SELECT price FROM products WHERE name LIKE 'Petsmart%' ORDER BY id LIMIT 1");
            $price = (int)($stmt->fetchColumn() ?: 0);
            return $price ?: 20000; // fallback nếu chưa có
        } else { // rei
            $stmt = $pdo->query("SELECT price FROM products WHERE name LIKE 'REI%' ORDER BY id LIMIT 1");
            $price = (int)($stmt->fetchColumn() ?: 0);
            return $price ?: 30000; // fallback nếu chưa có
        }
    }

    public function index() {
        $cart  = $_SESSION['cart'] ?? [];
        $total = 0; foreach ($cart as $it) $total += (int)$it['price'];
        $this->view('cart/index', ['title'=>'Giỏ hàng', 'cart'=>$cart, 'total'=>$total]);
    }

    /**
     * Thêm acc vào giỏ theo ID account (POST id)
     * Giá được set theo giá hiện tại trong DB (bảng products).
     */
    public function add() {
        $base = $this->baseUrl();
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) return Response::redirect($base.'/cart');

        $st = Database::pdo()->prepare("SELECT id, product, username, note, status
                                        FROM accounts WHERE id=? LIMIT 1");
        $st->execute([$id]);
        $acc = $st->fetch();

        if (!$acc || $acc['status'] !== 'available') {
            return Response::redirect($base.'/cart');
        }

        $_SESSION['cart'] ??= [];
        // dùng id làm key để không trùng item
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = [
                'id'       => (int)$acc['id'],
                'product'  => strtolower($acc['product']),
                'username' => $acc['username'],
                'note'     => $acc['note'] ?? '',
                'price'    => $this->priceOf($acc['product']), // GIÁ HIỆN TẠI
            ];
        }

        return Response::redirect($base.'/cart');
    }

    /** Xoá một item trong giỏ (POST id = account_id) */
    public function remove() {
        $base = $this->baseUrl();
        $id = (int)($_POST['id'] ?? 0);
        if (isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
        return Response::redirect($base.'/cart');
    }

    /**
     * Thanh toán:
     * - Re-calc lại GIÁ theo DB (products) cho từng item trong giỏ
     * - Kiểm tra ví, đủ tiền thì trừ ví + tạo order + mark account sold
     * - Trả về trang success, hoặc insufficient nếu không đủ tiền
     */
    public function checkout() {
        $base = $this->baseUrl();
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) return Response::redirect($base.'/cart');

        $uid = Auth::id() ?? 0;
        if (!$uid) return Response::redirect($base.'/auth/login');

        $pdo = Database::pdo();

        // TÍNH LẠI GIÁ THEO DB (phòng admin vừa đổi giá)
        $total = 0;
        foreach ($cart as $key => $it) {
            $newPrice = $this->priceOf($it['product']);
            $_SESSION['cart'][$key]['price'] = $newPrice;
            $total += (int)$newPrice;
        }
        $cart = $_SESSION['cart']; // cập nhật lại biến cục bộ sau khi chỉnh giá

        // Lấy số dư hiện tại
        $st = $pdo->prepare("SELECT balance FROM users WHERE id=?");
        $st->execute([$uid]);
        $balance = (float)$st->fetchColumn();

        if ($balance < $total) {
            // Không đủ tiền -> trang báo nạp thêm
            return $this->view('cart/insufficient', [
                'title'  => 'Không đủ tiền',
                'need'   => $total - $balance,
                'total'  => $total,
                'has'    => $balance
            ]);
        }

        // Đủ tiền -> trừ tiền + tạo đơn + mark sold
        $pdo->beginTransaction();
        try {
            // Trừ ví
            $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id=?")
                ->execute([$total, $uid]);

            // Tạo đơn
            $st = $pdo->prepare("INSERT INTO orders (user_id,total,status,created_at) VALUES (?,?,?,NOW())");
            $st->execute([$uid, $total, 'paid']);
            $orderId = (int)$pdo->lastInsertId();

            // Tạo order_items + mark accounts sold
            $oi  = $pdo->prepare("INSERT INTO order_items (order_id,account_id,price,created_at) VALUES (?,?,?,NOW())");
            $upd = $pdo->prepare("UPDATE accounts SET status='sold' WHERE id=? AND status='available'");

            foreach ($cart as $it) {
                $oi->execute([$orderId, (int)$it['id'], (int)$it['price']]);
                $upd->execute([(int)$it['id']]);
            }

            $pdo->commit();
            $items = $cart;
            unset($_SESSION['cart']);

            $this->view('cart/success', [
                'title'   => 'Thanh toán thành công',
                'orderId' => $orderId,
                'total'   => $total,
                'items'   => $items
            ]);
        } catch (\Throwable $e) {
            $pdo->rollBack();
            return Response::redirect($base.'/cart');
        }
    }
}
