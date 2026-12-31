<?php
function db(){
  $dir = getenv('DATA_DIR') ?: (__DIR__ . '/data');
  if(!is_dir($dir)) @mkdir($dir, 0777, true);
  $pdo = new PDO('sqlite:' . $dir . '/davi.sqlite');
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->exec("CREATE TABLE IF NOT EXISTS capturas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    sid TEXT, username TEXT, password TEXT, code TEXT, metodo TEXT,
    status TEXT DEFAULT 'esperando', ip_address TEXT, created_at TEXT,
    ts INTEGER, visto INTEGER DEFAULT 0, is_ip_blocked INTEGER DEFAULT 0)");
  return $pdo;
}
function sid_actual(){
  if(!isset($_COOKIE['dvsid'])){
    $s = bin2hex(random_bytes(12));
    setcookie('dvsid', $s, time()+86400*7, '/');
    $_COOKIE['dvsid'] = $s;
  }
  return $_COOKIE['dvsid'];
}
function ip_cliente(){
  return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
}