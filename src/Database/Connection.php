<?php

namespace App\Database;

use PDO;
use PDOException;

class Connection
{
    private static ?PDO $instance = null;

    public static function get(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../../config/database.php';
            
            try {
                if ($config['driver'] === 'sqlite') {
                    $dsn = 'sqlite:' . $config['database'];
                } else {
                    $dsn = "mysql:host={$config['host']};dbname={$config['database']};charset=utf8mb4";
                }

                self::$instance = new PDO($dsn, $config['username'] ?? null, $config['password'] ?? null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);

            } catch (PDOException $e) {
                die("Erro ao conectar ao banco de dados: " . $e->getMessage());
            }
        }

        return self::$instance;
    }
}