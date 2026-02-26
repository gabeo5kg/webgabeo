<?php
namespace App\Core;

class Controller {
  protected function view(string $view, array $data = [], string $layout = 'layouts/main') {
    extract($data, EXTR_SKIP);
    ob_start();
    require __DIR__ . "/../Views/{$view}.php";
    $content = ob_get_clean();
    require __DIR__ . "/../Views/{$layout}.php";
  }
}
