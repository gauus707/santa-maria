<?php

declare(strict_types=1);

namespace App\Core;

abstract class Model
{
    protected Database $db;
    protected string   $table  = '';
    protected string   $pk     = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ── CRUD base ──────────────────────────────
    public function find(int $id): array|false
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE {$this->pk} = ? LIMIT 1",
            [$id]
        );
    }

    public function findBy(string $column, mixed $value): array|false
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE {$column} = ? LIMIT 1",
            [$value]
        );
    }

    public function findAllBy(string $column, mixed $value): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE {$column} = ?",
            [$value]
        );
    }

    public function all(string $orderBy = '', int $limit = 0): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($orderBy) $sql .= " ORDER BY {$orderBy}";
        if ($limit)   $sql .= " LIMIT {$limit}";
        return $this->db->fetchAll($sql);
    }

    public function count(string $where = '', array $params = []): int
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($where) $sql .= " WHERE {$where}";
        $row = $this->db->fetchOne($sql, $params);
        return (int) ($row['total'] ?? 0);
    }

    public function delete(int $id): int
    {
        return $this->db->execute(
            "DELETE FROM {$this->table} WHERE {$this->pk} = ?",
            [$id]
        );
    }

    // ── Paginación ─────────────────────────────
    public function paginate(
        string $where   = '',
        array  $params  = [],
        int    $page    = 1,
        int    $perPage = 12,
        string $orderBy = 'id DESC'
    ): array {
        $page    = max(1, $page);
        $offset  = ($page - 1) * $perPage;
        $cond    = $where ? "WHERE {$where}" : '';

        $total = (int) ($this->db->fetchOne(
            "SELECT COUNT(*) as c FROM {$this->table} {$cond}",
            $params
        )['c'] ?? 0);

        $items = $this->db->fetchAll(
            "SELECT * FROM {$this->table} {$cond} ORDER BY {$orderBy} LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $offset])
        );

        return [
            'items'        => $items,
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => (int) ceil($total / $perPage),
            'from'         => $offset + 1,
            'to'           => min($offset + $perPage, $total),
        ];
    }

    // ── Helpers ────────────────────────────────
    protected function now(): string
    {
        return date('Y-m-d H:i:s');
    }

    protected function slug(string $text): string
    {
        $text = mb_strtolower(trim($text));
        $text = preg_replace('/[áàäâ]/u', 'a', $text);
        $text = preg_replace('/[éèëê]/u', 'e', $text);
        $text = preg_replace('/[íìïî]/u', 'i', $text);
        $text = preg_replace('/[óòöô]/u', 'o', $text);
        $text = preg_replace('/[úùüû]/u', 'u', $text);
        $text = preg_replace('/[ñ]/u', 'n', $text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }
}
