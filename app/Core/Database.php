<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

final class Database
{
    /*
     * PDO kết nối MySQL từ host/port/database và tài khoản trong config/database.php.
     * Giữ một connection mỗi request; lỗi được ném ra để entry point xử lý,
     * không in thông tin kết nối ra trang. Phiên MySQL và PHP cùng giờ Việt Nam.
     */
    public static function connection(): PDO
    {
        static $connection;
        if (!$connection) {
            $c = require PROJECT_ROOT . '/config/database.php';
            $connection = new PDO(
                "mysql:host={$c['host']};port={$c['port']};dbname={$c['database']};charset=utf8mb4",
                $c['username'],
                $c['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ],
            );
            // DATETIME values use Vietnam local time, matching PHP and dashboard boundaries.
            $connection->exec("SET time_zone = '+07:00'");
        }
        return $connection;
    }
}
