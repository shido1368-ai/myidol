<?php
declare(strict_types=1);

namespace MyIdol\Database;

use PDO;
use RuntimeException;

final class Connection
{
    public static function create(): PDO
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $database = getenv('DB_NAME') ?: 'myidol';
        $username = getenv('DB_USER');
        $password = getenv('DB_PASSWORD');

        if ($username === false || $password === false) {
            throw new RuntimeException('Thiếu cấu hình DB_USER hoặc DB_PASSWORD. Hãy tạo file .env từ .env.example.');
        }

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $database);

        return new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
