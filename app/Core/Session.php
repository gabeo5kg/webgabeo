<?php
namespace App\Core;

class Session {
  public static function get(string $k, $d=null){ return $_SESSION[$k] ?? $d; }
  public static function set(string $k, $v){ $_SESSION[$k]=$v; }
  public static function forget(string $k){ unset($_SESSION[$k]); }
  public static function flash(string $k, ?string $v=null){
    if($v!==null){ $_SESSION['_flash'][$k]=$v; return; }
    $val = $_SESSION['_flash'][$k] ?? null;
    if(isset($_SESSION['_flash'][$k])) unset($_SESSION['_flash'][$k]);
    return $val;
  }
}
