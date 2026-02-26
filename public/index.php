<?php
declare(strict_types=1);
session_start();
error_reporting(E_ALL);
ini_set('display_errors', '1');

/**
 * ====== LOAD CORE ======
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Core/Request.php';
require_once __DIR__ . '/../app/Core/Response.php';
require_once __DIR__ . '/../app/Core/Controller.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Session.php';
require_once __DIR__ . '/../app/Core/Auth.php';

/**
 * ====== AUTOLOAD RECURSIVE (nạp toàn bộ Controllers & Models, kể cả trong thư mục con) ======
 */
function requireDirRecursive(string $path): void {
    foreach (scandir($path) as $file) {
        if ($file === '.' || $file === '..') continue;
        $full = $path . DIRECTORY_SEPARATOR . $file;
        if (is_dir($full)) {
            requireDirRecursive($full);
        } elseif (substr($file, -4) === '.php') {
            require_once $full;
        }
    }
}
requireDirRecursive(__DIR__ . '/../app/Controllers');
requireDirRecursive(__DIR__ . '/../app/Models');

/**
 * ====== TỰ ĐỘNG TẠO BẢNG (MIGRATION) & ADMIN MẶC ĐỊNH ======
 */
\App\Core\Database::migrate();

/**
 * ====== KHỞI TẠO ROUTER & NẠP ROUTE ======
 */
$router = new \App\Core\Router();
require __DIR__ . '/../config/routes.php';

/**
 * ====== CHẠY ỨNG DỤNG ======
 */
$router->dispatch(\App\Core\Request::fromGlobals());
