<?php
declare(strict_types=1);

final class Database {
  private static ?PDO $pdo = null;

  public static function pdo(): PDO {
    if (!self::$pdo) {
      $host = 'host.containers.internal';
      $port = '3308';
      $name = 'shop';
      $user = 'shop_user';
      $pass = 'shop_pass';

      $dsn = "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4";
      self::$pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      ]);
    }
    return self::$pdo;
  }
}
