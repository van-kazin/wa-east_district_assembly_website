<?php
// db.php — PDO Database Connection
require_once __DIR__ . '/config.php';

class DB {
    private static ?PDO $pdo = null;

    public static function conn(): PDO {
        if (self::$pdo === null) {
            $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset='.DB_CHARSET;
            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // Show friendly error during development
                die('<div style="font-family:sans-serif;padding:40px;background:#fff0f0;border:2px solid red;margin:40px;border-radius:8px;">
                    <h2 style="color:red;">Database Connection Failed</h2>
                    <p><strong>Error:</strong> '.$e->getMessage().'</p>
                    <p><strong>Fix:</strong> Check config.php — DB_HOST, DB_NAME, DB_USER, DB_PASS</p>
                    <p>Make sure MySQL is running in XAMPP Control Panel.</p>
                </div>');
            }
        }
        return self::$pdo;
    }

    public static function all(string $sql, array $p = []): array {
        $st = self::conn()->prepare($sql); $st->execute($p); return $st->fetchAll();
    }
    public static function one(string $sql, array $p = []): ?array {
        $st = self::conn()->prepare($sql); $st->execute($p); return $st->fetch() ?: null;
    }
    public static function run(string $sql, array $p = []): int {
        $st = self::conn()->prepare($sql); $st->execute($p);
        return (int)self::conn()->lastInsertId();
    }
    public static function count(string $sql, array $p = []): int {
        $st = self::conn()->prepare($sql); $st->execute($p); return (int)$st->fetchColumn();
    }
}
