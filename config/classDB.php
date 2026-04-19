<?php
// config/classDB.php

class classDB
{
    private static $instance = null;
    private $pdo;

    private function __construct()
    {
        $host = 'localhost';
        $dbname = 'saranchuk_205s9';          // ← Замените на вашу БД
        $username = 'saranchuk-205s9';          // ← Замените
        $password = '83UiXNuwBtRIJBv';              // ← Замените

        try {
            $this->pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die("Ошибка подключения к БД: " . $e->getMessage());
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function get($query, $params = [], $queryType = 'select')
    {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        if ($queryType === 'searchCount') {
            return $stmt->fetchAll();
        } else {
            return $stmt->fetchAll();
        }
    }

    public function prepare($query)
    {
        return $this->pdo->prepare($query);
    }

    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }
}