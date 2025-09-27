<?php 

use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__ . "/../..");
$dotenv->load();
class Database {
    private static $connection;

    public static function connect() {
        try {
            self::$connection = new PDO (
                $_ENV['DB_DSN'], 
                $_ENV['DB_USER'], 
                $_ENV['DB_PASS'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
            return self::$connection;
            
        } catch (PDOException $e) {
            throw new Exception("Database connection failed: " . $e->getMessage());
        }
    }

    public static function disconnect() {
        self::$connection = null; 
    }

}