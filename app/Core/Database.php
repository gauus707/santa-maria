<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;

class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        // Modo demo: usar SQLite si MySQL no está disponible
        if ($_ENV['APP_ENV'] === 'demo' || !isset($_ENV['DB_HOST'])) {
            $dbPath = __DIR__ . '/../../database/santa_maria.db';
            $dsn = "sqlite:$dbPath";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
        } else {
            $host   = $_ENV['DB_HOST'] ?? 'localhost';
            $port   = $_ENV['DB_PORT'] ?? '3306';
            $dbname = $_ENV['DB_NAME'] ?? 'santa_maria';
            $user   = $_ENV['DB_USER'] ?? 'root';
            $pass   = $_ENV['DB_PASS'] ?? '';

            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            ];
            $user = $user;
            $pass = $pass;
        }

        try {
            if (isset($user) && isset($pass)) {
                $this->pdo = new PDO($dsn, $user, $pass, $options);
            } else {
                $this->pdo = new PDO($dsn, null, null, $options);
            }
        } catch (PDOException $e) {
            $msg = ($_ENV['APP_DEBUG'] ?? false)
                ? 'Error de conexión a la BD: ' . $e->getMessage()
                : 'Error de conexión a la base de datos.';
            die($msg);
        }
    }

    // Singleton: una sola conexión por request
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // ── Consulta con parámetros vinculados ─────
    public function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // ── Obtener todos los registros ────────────
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    // ── Obtener un solo registro ───────────────
    public function fetchOne(string $sql, array $params = []): array|false
    {
        return $this->query($sql, $params)->fetch();
    }

    // ── Insertar y retornar el ID generado ─────
    public function insert(string $sql, array $params = []): int|string
    {
        $this->query($sql, $params);
        return $this->pdo->lastInsertId();
    }

    // ── Ejecutar (UPDATE / DELETE) ─────────────
    public function execute(string $sql, array $params = []): int
    {
        return $this->query($sql, $params)->rowCount();
    }

    // ── Transacciones ──────────────────────────
    public function beginTransaction(): void  { $this->pdo->beginTransaction(); }
    public function commit(): void            { $this->pdo->commit(); }
    public function rollback(): void          { $this->pdo->rollBack(); }

    // ── Escapar para LIKE ──────────────────────
    public function escapeLike(string $value): string
    {
        return '%' . str_replace(['%', '_'], ['\%', '\_'], $value) . '%';
    }
}
