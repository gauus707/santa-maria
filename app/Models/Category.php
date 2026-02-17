<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    protected string $table = 'categories';

    public function getAllActive(): array
    {
        return $this->db->fetchAll(
            "SELECT c.*, COUNT(p.id) as product_count
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1
             GROUP BY c.id
             ORDER BY c.name ASC"
        );
    }

    public function getBySlug(string $slug): array|false
    {
        return $this->findBy('slug', $slug);
    }

    public function create(array $data): int|string
    {
        $slug = $this->slug($data['name']);
        return $this->db->insert(
            "INSERT INTO categories (name, slug, description, image_url, created_at)
             VALUES (?, ?, ?, ?, ?)",
            [$data['name'], $slug, $data['description'] ?? '', $data['image_url'] ?? null, $this->now()]
        );
    }
}
