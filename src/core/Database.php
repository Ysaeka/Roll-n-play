<?php
namespace core;
use PDO;

class Database {

    private static ?PDO $pdo = null;

    public static function pdo(): PDO {
        try {
            if (!self::$pdo) {
                $config = require dirname(__DIR__,2).'/config/config.php';
                self::$pdo = new PDO("mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset=utf8mb4", 
                $config['db']['user'], $config['db']['pass'],
                [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
            }
            return self::$pdo;
        } catch (Exception $e) {

            die('connexion échouée' . $e->getMessage());
        }
    }
}
