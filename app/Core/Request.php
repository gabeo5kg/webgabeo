<?php
namespace App\Core;

class Request {
  public static function fromGlobals(): self { return new self(); }
  public function method(): string { return $_SERVER['REQUEST_METHOD'] ?? 'GET'; }

  public function path(): string {
    $uriPath   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $scriptDir = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/'); // vd: /shopgabeo/public

    if ($scriptDir && strpos($uriPath, $scriptDir) === 0) {
      $uriPath = substr($uriPath, strlen($scriptDir));
    }

    // fallback nếu ai đó vào /shopgabeo/ (đã bật rewrite)
    $projectBase = '/shopgabeo';
    if ($uriPath !== '/' && strpos($uriPath, $projectBase) === 0) {
      $uriPath = substr($uriPath, strlen($projectBase));
    }

    $uriPath = '/' . ltrim($uriPath, '/');
    $uriPath = rtrim($uriPath, '/');
    return $uriPath === '' ? '/' : $uriPath;
  }

  public function input(string $key, $default=null) {
    return $_POST[$key] ?? $_GET[$key] ?? $default;
  }
}
