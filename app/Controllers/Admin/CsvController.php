<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Response;
use App\Core\Session;
use App\Models\Account;

class CsvController extends Controller {

  private function guard() {
    $cfg    = require __DIR__ . '/../../../config/config.php';
    $base   = rtrim($cfg['app']['base_url'], '/');
    $public = $base . '/public';
    if (!Auth::check() || !Auth::isAdmin()) {
      Response::redirect($public . '/');
      return false;
    }
    return ['base'=>$base, 'public'=>$public];
  }

  /** Trang CSV (form upload + nút export) */
  public function index() {
    $ctx = $this->guard(); if (!$ctx) return;
    $flash = Session::flash('csv_notice');
    $this->view('admin/csv/index', [
      'title'=>'Nhập / Xuất CSV kho acc',
      'flash'=>$flash
    ], 'layouts/admin');
  }

  /** Xử lý upload & nhập CSV */
  public function import() {
    $ctx = $this->guard(); if (!$ctx) return;
    $public = $ctx['public'];

    if (empty($_FILES['csv']['tmp_name']) || $_FILES['csv']['error'] !== UPLOAD_ERR_OK) {
      Session::flash('csv_notice', 'Vui lòng chọn file CSV hợp lệ.');
      return Response::redirect($public . '/admin/csv');
    }

    // Giới hạn tệp 5MB
    if (($_FILES['csv']['size'] ?? 0) > 5 * 1024 * 1024) {
      Session::flash('csv_notice', 'File quá lớn (tối đa 5MB).');
      return Response::redirect($public . '/admin/csv');
    }

    $tmp = $_FILES['csv']['tmp_name'];
    $fh = fopen($tmp, 'r');
    if (!$fh) {
      Session::flash('csv_notice', 'Không đọc được file CSV.');
      return Response::redirect($public . '/admin/csv');
    }

    // Đọc header
    $header = fgetcsv($fh);
    // Chấp nhận 2 dạng header:
    // 1) username,password,note
    // 2) product,username,password,note
    $cols = array_map('strtolower', array_map('trim', $header ?: []));
    $modeWithProduct = false;

    if ($cols === ['username','password','note']) {
      $modeWithProduct = false;
    } elseif ($cols === ['product','username','password','note']) {
      $modeWithProduct = true;
    } else {
      fclose($fh);
      Session::flash('csv_notice', 'CSV sai header. Hỗ trợ: (username,password,note) hoặc (product,username,password,note).');
      return Response::redirect($public . '/admin/csv');
    }

    $rows = [];
    while (($row = fgetcsv($fh)) !== false) {
      if ($modeWithProduct) {
        $rows[] = [
          'product'  => trim($row[0] ?? ''),
          'username' => trim($row[1] ?? ''),
          'password' => trim($row[2] ?? ''),
          'note'     => trim($row[3] ?? ''),
        ];
      } else {
        $rows[] = [
          'product'  => null,
          'username' => trim($row[0] ?? ''),
          'password' => trim($row[1] ?? ''),
          'note'     => trim($row[2] ?? ''),
        ];
      }
    }
    fclose($fh);

    $inserted = Account::createMany($rows);
    Session::flash('csv_notice', "Đã nhập thành công {$inserted} tài khoản.");
    return Response::redirect($public . '/admin/csv');
  }

  /** Xuất CSV tất cả accounts */
  public function export() {
    $ctx = $this->guard(); if (!$ctx) return;

    $filename = 'accounts_export_' . date('Y-m-d_His') . '.csv';
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="'.$filename.'"');

    // BOM UTF-8 để Excel hiển thị tiếng Việt đúng
    echo "\xEF\xBB\xBF";

    $out = fopen('php://output', 'w');
    // header
    fputcsv($out, ['product','username','password','note','status','created_at']);

    foreach (Account::all() as $a) {
      fputcsv($out, [
        $a['product'],
        $a['username'],
        $a['password'],
        $a['note'],
        $a['status'],
        $a['created_at'],
      ]);
    }
    fclose($out);
    exit;
  }
}
