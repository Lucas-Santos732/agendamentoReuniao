<?php

namespace App\Config; // Lembre de manter o namespace Api conforme seu composer.json

use PDO;
use PDOException;
use Exception;

class Database {
    // Singleton: Mantém uma única conexão aberta para economizar memória
    private static $instance = null;

    private function __construct() {}
    private function __clone() {}

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            try {
                // 1. Pega dados do .env (muito mais seguro)
                $host = $_ENV['DB_HOST'] ?? 'localhost';
                $db   = $_ENV['DB_NAME'] ?? 'postgres';
                $user = $_ENV['DB_USER'] ?? 'postgres';
                $pass = $_ENV['DB_PASS'] ?? '';
                $port = $_ENV['DB_PORT'] ?? '5432'; // Porta padrão do Postgres

                // 2. DSN do PostgreSQL (Não usa 'charset=utf8mb4' aqui)
                $dsn = "pgsql:host={$host};port={$port};dbname={$db}";
                
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];

                self::$instance = new PDO($dsn, $user, $pass, $options);
                
                // 3. Define o charset corretamente para Postgres (opcional, mas recomendado)
                self::$instance->exec("SET NAMES 'UTF8'");

            } catch (PDOException $e) {
                // 4. IMPORTANTE: Não use 'die' aqui. 
                // Jogue o erro para cima para que o seu ExceptionHandler capture e logue.
                throw new Exception("Erro de Conexão com o Banco: " . $e->getMessage());
            }
        }

        return self::$instance;
    }
}