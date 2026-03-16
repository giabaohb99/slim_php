<?php
namespace App\Core;

use PDO;
use PDOException;

class Database {
    private static $connection = null;

    public static function getConnection() {
        if (self::$connection === null) {
            $host = DB_HOST; // Lấy từ file config.php
            $dbName = DB_NAME;
            $user = DB_USER;
            $password = DB_PASS;
            
            try {
                self::$connection = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8", $user, $password);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                
                // Khởi tạo table mẫu nếu chưa có
                self::initTable();

            } catch (PDOException $e) {
                die("Lỗi kết nối CSDL: " . $e->getMessage());
            }
        }
        return self::$connection;
    }

    private static function initTable() {
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            role VARCHAR(50) DEFAULT 'user'
        )";
        self::$connection->exec($sql);
    }
}
