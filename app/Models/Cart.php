<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Cart extends Model
{
    protected string $table = 'cart_items';

    // ── Obtener carrito del usuario ────────────
    public function getCartByUser(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT ci.*, p.name, p.slug, p.price, p.stock, p.image_url,
                    p.indima_cert, (ci.quantity * p.price) as subtotal
             FROM cart_items ci
             JOIN products p ON p.id = ci.product_id
             WHERE ci.user_id = ?
             ORDER BY ci.added_at DESC",
            [$userId]
        );
    }

    // ── Agregar o actualizar ítem ──────────────
    public function addItem(int $userId, int $productId, int $qty = 1): void
    {
        $existing = $this->db->fetchOne(
            "SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?",
            [$userId, $productId]
        );

        if ($existing) {
            $this->db->execute(
                "UPDATE cart_items SET quantity = quantity + ?, added_at = ? WHERE id = ?",
                [$qty, $this->now(), $existing['id']]
            );
        } else {
            $this->db->insert(
                "INSERT INTO cart_items (user_id, product_id, quantity, added_at)
                 VALUES (?, ?, ?, ?)",
                [$userId, $productId, $qty, $this->now()]
            );
        }
    }

    // ── Actualizar cantidad ────────────────────
    public function updateQty(int $itemId, int $userId, int $qty): bool
    {
        if ($qty <= 0) {
            return $this->removeItem($itemId, $userId) > 0;
        }
        return (bool) $this->db->execute(
            "UPDATE cart_items SET quantity = ? WHERE id = ? AND user_id = ?",
            [$qty, $itemId, $userId]
        );
    }

    // ── Eliminar ítem ──────────────────────────
    public function removeItem(int $itemId, int $userId): int
    {
        return $this->db->execute(
            "DELETE FROM cart_items WHERE id = ? AND user_id = ?",
            [$itemId, $userId]
        );
    }

    // ── Vaciar carrito ─────────────────────────
    public function clearCart(int $userId): void
    {
        $this->db->execute("DELETE FROM cart_items WHERE user_id = ?", [$userId]);
    }

    // ── Resumen del carrito ────────────────────
    public function getSummary(int $userId): array
    {
        $items    = $this->getCartByUser($userId);
        $subtotal = array_sum(array_column($items, 'subtotal'));
        $shipping = $subtotal >= 150000 ? 0 : 12000; // envío gratis > $150.000 COP
        $total    = $subtotal + $shipping;
        $count    = array_sum(array_column($items, 'quantity'));

        return [
            'items'    => $items,
            'count'    => $count,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total'    => $total,
        ];
    }

    // ── Contar ítems (para badge de la nav) ────
    public function countItems(int $userId): int
    {
        $row = $this->db->fetchOne(
            "SELECT COALESCE(SUM(quantity), 0) as total FROM cart_items WHERE user_id = ?",
            [$userId]
        );
        return (int) ($row['total'] ?? 0);
    }

    // ── Fusionar carrito de sesión con BD ──────
    public function mergeSessionCart(int $userId, array $sessionItems): void
    {
        foreach ($sessionItems as $item) {
            $this->addItem($userId, (int) $item['product_id'], (int) $item['quantity']);
        }
    }
}
