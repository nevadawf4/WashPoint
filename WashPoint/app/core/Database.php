<?php
class Database
{
    private static $pdo = null;

    public static function conn()
    {
        if (!self::$pdo) {
            self::$pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER, DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );
        }
        return self::$pdo;
    }

    public static function query($sql, $params = [])
    {
        $st = self::conn()->prepare($sql);
        $st->execute($params);
        return $st;
    }
}
