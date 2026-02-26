<?php
namespace App\Core;

class Router {
  private array $routes = ['GET'=>[], 'POST'=>[]];

  public function get(string $path, $handler): void { $this->routes['GET'][$path] = $handler; }
  public function post(string $path, $handler): void { $this->routes['POST'][$path] = $handler; }

  public function dispatch(Request $req) {
    $method = $req->method();
    $path = $req->path();
    if ($path === '') $path = '/';           // đảm bảo chuẩn
    if (!isset($this->routes[$method][$path])) {
      http_response_code(404);
      echo "404 Not Found (path: {$path})";  // gợi ý debug nếu còn lỗi
      return;
    }
    $handler = $this->routes[$method][$path];
    if (is_array($handler)) {
      [$class, $action] = $handler;
      $obj = new $class();
      return $obj->$action($req, new Response());
    }
    return $handler($req, new Response());
  }
}
