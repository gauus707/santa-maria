<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Product extends Model
{
    protected string $table = 'products';

    // ── Catálogo público con filtros ───────────
    public function getCatalog(
        array  $filters = [],
        int    $page    = 1,
        int    $perPage = 12
    ): array {
        $where  = ['p.is_active = 1'];
        $params = [];

        if (!empty($filters['category_id'])) {
            $where[]  = 'p.category_id = ?';
            $params[] = (int) $filters['category_id'];
        }
        if (!empty($filters['search'])) {
            $where[]  = '(p.name LIKE ? OR p.description LIKE ? OR p.properties LIKE ?)';
            $term     = $this->db->escapeLike($filters['search']);
            $params   = array_merge($params, [$term, $term, $term]);
        }
        if (isset($filters['invima']) && $filters['invima'] !== '') {
            $where[]  = 'p.indima_cert = ?';
            $params[] = (int) $filters['invima'];
        }
        if (!empty($filters['price_min'])) {
            $where[]  = 'p.price >= ?';
            $params[] = (float) $filters['price_min'];
        }
        if (!empty($filters['price_max'])) {
            $where[]  = 'p.price <= ?';
            $params[] = (float) $filters['price_max'];
        }
        if (!empty($filters['in_stock'])) {
            $where[]  = 'p.stock > 0';
        }

        $whereStr = 'WHERE ' . implode(' AND ', $where);
        $orderBy  = match ($filters['order'] ?? 'newest') {
            'price_asc'  => 'p.price ASC',
            'price_desc' => 'p.price DESC',
            'name'       => 'p.name ASC',
            default      => 'p.created_at DESC',
        };

        $offset = ($page - 1) * $perPage;

        $total = (int) ($this->db->fetchOne(
            "SELECT COUNT(*) as c
             FROM products p
             JOIN categories c ON c.id = p.category_id
             {$whereStr}",
            $params
        )['c'] ?? 0);

        $items = $this->db->fetchAll(
            "SELECT p.*, c.name as category_name, c.slug as category_slug
             FROM products p
             JOIN categories c ON c.id = p.category_id
             {$whereStr}
             ORDER BY {$orderBy}
             LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $offset])
        );

        return [
            'items'        => $items,
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => max(1, (int) ceil($total / $perPage)),
        ];
    }

    // ── Detalle de producto por slug ───────────
    public function getBySlug(string $slug): array|false
    {
        return $this->db->fetchOne(
            "SELECT p.*, c.name as category_name, c.slug as category_slug
             FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE p.slug = ? AND p.is_active = 1
             LIMIT 1",
            [$slug]
        );
    }

    // ── Productos relacionados ─────────────────
    public function getRelated(int $categoryId, int $excludeId, int $limit = 4): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM products
             WHERE category_id = ? AND id != ? AND is_active = 1
             ORDER BY RAND() LIMIT ?",
            [$categoryId, $excludeId, $limit]
        );
    }

    // ── Productos más vendidos ─────────────────
    public function getBestsellers(int $limit = 8): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, COALESCE(SUM(oi.quantity), 0) as sold
             FROM products p
             LEFT JOIN order_items oi ON oi.product_id = p.id
             LEFT JOIN orders o ON o.id = oi.order_id AND o.status NOT IN ('cancelled','pending')
             WHERE p.is_active = 1
             GROUP BY p.id
             ORDER BY sold DESC, p.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    // ── Crear producto (admin) ─────────────────
    public function create(array $data): int|string
    {
        $slug = $this->generateUniqueSlug($data['name']);
        return $this->db->insert(
            "INSERT INTO products
             (category_id, name, slug, description, properties, usage_guide,
              price, stock, indima_cert, image_url, images, is_active, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['category_id'],
                $data['name'],
                $slug,
                $data['description'] ?? '',
                $data['properties']  ?? '',
                $data['usage_guide'] ?? '',
                $data['price'],
                $data['stock']       ?? 0,
                $data['indima_cert'] ?? 0,
                $data['image_url']   ?? null,
                $data['images']      ?? null,
                $data['is_active']   ?? 1,
                $this->now(),
            ]
        );
    }

    // ── Actualizar producto (admin) ────────────
    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE products SET
             category_id = ?, name = ?, description = ?, properties = ?,
             usage_guide = ?, price = ?, stock = ?, indima_cert = ?,
             image_url = ?, is_active = ?, updated_at = ?
             WHERE id = ?",
            [
                $data['category_id'],
                $data['name'],
                $data['description'] ?? '',
                $data['properties']  ?? '',
                $data['usage_guide'] ?? '',
                $data['price'],
                $data['stock'],
                $data['indima_cert'] ?? 0,
                $data['image_url'],
                $data['is_active'] ?? 1,
                $this->now(),
                $id,
            ]
        );
    }

    // ── Descontar stock (al confirmar pago) ────
    public function decrementStock(int $id, int $qty): bool
    {
        $affected = $this->db->execute(
            "UPDATE products SET stock = stock - ?
             WHERE id = ? AND stock >= ?",
            [$qty, $id, $qty]
        );
        return $affected > 0;
    }

    // ── Alertas de stock bajo ──────────────────
    public function getLowStock(int $threshold = 5): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM products WHERE stock <= ? AND is_active = 1 ORDER BY stock ASC",
            [$threshold]
        );
    }

    // ── Slug único ─────────────────────────────
    private function generateUniqueSlug(string $name): string
    {
        $base = $this->slug($name);
        $slug = $base;
        $i    = 1;
        while ($this->db->fetchOne("SELECT id FROM products WHERE slug = ?", [$slug])) {
            $slug = "{$base}-{$i}";
            $i++;
        }
        return $slug;
    }

    // ── Admin: todos los productos paginados ───
    public function adminList(int $page = 1): array
    {
        return $this->paginate('', [], $page, 20, 'created_at DESC');
    }
}
