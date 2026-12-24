<?php

class Database {
    public function getConnection() {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $dbName = getenv('DB_NAME') ?: 'roomflow';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS');
        if ($pass === false) {
            $pass = '';
        }

        try {
            $dsn = "mysql:dbname={$dbName};host={$host};charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            return $pdo;
        } catch (PDOException $err) {
            error_log('Erro de conexão com o banco de dados: ' . $err->getMessage());
            throw new RuntimeException('Não foi possível conectar ao banco de dados.');
        }
    }
}