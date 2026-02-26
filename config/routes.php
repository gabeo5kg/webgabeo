<?php
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\Admin\DashboardController as AdminDashboard;

use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\ProductsController;
use App\Controllers\Admin\AccountsController;
use App\Controllers\Admin\OrdersController;
use App\Controllers\Admin\CsvController;
use App\Controllers\ProductController;
use App\Controllers\CartController;
use App\Controllers\WalletController;
use App\Controllers\Admin\TopupsController;
use App\Controllers\OrderController;

/** Trang chủ + demo products */
$router->get('/', [HomeController::class, 'index']);
$router->get('/products', [HomeController::class, 'products']);
$router->get('/products/petsmart', [HomeController::class, 'petsmart']);
$router->get('/products/rei', [HomeController::class, 'rei']);

/** Auth */
$router->get('/auth/login',    [AuthController::class, 'login']);
$router->post('/auth/login',   [AuthController::class, 'handleLogin']);
$router->get('/auth/register', [AuthController::class, 'register']);
$router->post('/auth/register',[AuthController::class, 'handleRegister']);
$router->get('/auth/logout',   [AuthController::class, 'logout']);

// Admin (chỉ cho role=admin)
$router->get('/admin',               [AdminDashboard::class, 'index']);
$router->get('/admin/dashboard',     [AdminDashboard::class, 'index']);


$router->get('/admin', [DashboardController::class, 'index']);
$router->get('/admin/dashboard', [DashboardController::class, 'index']);

$router->get('/admin/products', [ProductsController::class, 'index']);
$router->get('/admin/accounts', [AccountsController::class, 'index']);
$router->get('/admin/orders', [OrdersController::class, 'index']);
$router->get('/admin/csv', [CsvController::class, 'index']);

$router->get('/admin/csv',            [CsvController::class, 'index']);
$router->post('/admin/csv/import',    [CsvController::class, 'import']);   // upload & nhập CSV
$router->get('/admin/csv/export',     [CsvController::class, 'export']);   // xuất CSV tải về

$router->get('/products',             [ProductController::class, 'index']);
$router->get('/products/petsmart',    [ProductController::class, 'petsmart']);
$router->get('/products/rei',         [ProductController::class, 'rei']);


$router->get('/cart',             [CartController::class, 'index']);
$router->post('/cart/add',        [CartController::class, 'add']);
$router->post('/cart/remove',     [CartController::class, 'remove']);   // <— XOÁ
$router->post('/cart/checkout',   [CartController::class, 'checkout']); // <— THANH TOÁN DEMO

// Ví người dùng
$router->get('/wallet',           [WalletController::class, 'index']);
$router->post('/wallet/topup',    [WalletController::class, 'requestTopup']);

// Admin Topup

$router->get('/admin/topups',          [TopupsController::class, 'index']);
$router->get('/admin/topups/approve',  [TopupsController::class, 'approve']); // id lấy từ $_GET
$router->get('/admin/topups/reject',   [TopupsController::class, 'reject']);  // id lấy từ $_GET

// … các route admin khác …
$router->get('/admin/products', [ProductsController::class, 'index']);
$router->post('/admin/products/update-price', [ProductsController::class, 'updatePrice']); 


$router->get('/orders/my', [OrderController::class, 'my']);   // Lịch sử acc đã mua