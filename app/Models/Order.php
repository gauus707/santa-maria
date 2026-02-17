<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Order extends Model
{
    protected string $table = 'orders';

    const STATUS_PENDING   = 'pending';
    const STATUS_PAID      = 'paid';
    const STATUS_PREPARING = 'preparing';
    const STATUS_SHIPPED   = 'shipped';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_CANCELLED = 'cancelled';

    // ── Crear pedido desde el carrito ─────────
    public function createFromCart(int $userId, array $cartSummary, array $shippingData): int|string
    {
        $this->db->beginTransaction();
        try {
            // 1. Crear el pedido
            $orderId = $this->db->insert(
                "INSERT INTO orders
                 (user_id, status, subtotal, shipping, total,
                  shipping_name, shipping_phone, shipping_address, shipping_city,
                  payment_method, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $userId,
                    self::STATUS_PENDING,
                    $cartSummary['subtotal'],
                    $cartSummary['shipping'],
                    $cartSummary['total'],
                    $shippingData['name'],
                    $shippingData['phone'],
                    $shippingData['address'],
                    $shippingData['city'],
                    $shippingData['payment_method'] ?? 'mercadopago',
                    $this->now(),
                ]
            );

            // 2. Insertar ítems del pedido
            foreach ($cartSummary['items'] as $item) {
                $this->db->insert(
                    "INSERT INTO order_items (order_id, product_id, quantity, unit_price)
                     VALUES (?, ?, ?, ?)",
                    [$orderId, $item['product_id'], $item['quantity'], $item['price']]
                );
            }

            $this->db->commit();
            return $orderId;

        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    // ── Pedido completo con ítems ──────────────
    public function getWithItems(int $orderId, int $userId = 0): array|false
    {
        $cond   = $userId ? 'AND o.user_id = ?' : '';
        $params = $userId ? [$orderId, $userId] : [$orderId];

        $order = $this->db->fetchOne(
            "SELECT o.*, u.name as user_name, u.email as user_email
             FROM orders o
             JOIN users u ON u.id = o.user_id
             WHERE o.id = ? {$cond} LIMIT 1",
            $params
        );

        if (!$order) return false;

        $order['items'] = $this->db->fetchAll(
            "SELECT oi.*, p.name as product_name, p.slug, p.image_url
             FROM order_items oi
             JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id = ?",
            [$orderId]
        );

        return $order;
    }

    // ── Pedidos del usuario ────────────────────
    public function getUserOrders(int $userId, int $page = 1): array
    {
        return $this->paginate(
            'user_id = ?',
            [$userId],
            $page, 10,
            'created_at DESC'
        );
    }

    // ── Actualizar estado ──────────────────────
    public function updateStatus(int $orderId, string $status, string $trackingCode = ''): int
    {
        return $this->db->execute(
            "UPDATE orders SET status = ?, tracking_code = ?, updated_at = ? WHERE id = ?",
            [$status, $trackingCode, $this->now(), $orderId]
        );
    }

    // ── Confirmar pago (llamado desde webhook) ─
    public function confirmPayment(int $orderId, string $paymentId, string $method): void
    {
        $this->db->beginTransaction();
        try {
            // Actualizar pedido
            $this->db->execute(
                "UPDATE orders SET status = ?, payment_id = ?, payment_method = ?, updated_at = ? WHERE id = ?",
                [self::STATUS_PAID, $paymentId, $method, $this->now(), $orderId]
            );

            // Descontar stock de cada producto
            $items = $this->db->fetchAll(
                "SELECT * FROM order_items WHERE order_id = ?",
                [$orderId]
            );
            foreach ($items as $item) {
                $this->db->execute(
                    "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?",
                    [$item['quantity'], $item['product_id'], $item['quantity']]
                );
            }

            $this->db->commit();
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    // ── Admin: todos los pedidos ───────────────
    public function adminList(int $page = 1, string $status = ''): array
    {
        $where  = $status ? "status = ?" : '';
        $params = $status ? [$status]   : [];
        return $this->paginate($where, $params, $page, 20, 'created_at DESC');
    }

    // ── Métricas para el dashboard ─────────────
    public function getDashboardStats(): array
    {
        return [
            'today'   => $this->db->fetchOne(
                "SELECT COUNT(*) as c, COALESCE(SUM(total), 0) as t
                 FROM orders WHERE DATE(created_at) = CURDATE() AND status != 'cancelled'"
            ),
            'month'   => $this->db->fetchOne(
                "SELECT COUNT(*) as c, COALESCE(SUM(total), 0) as t
                 FROM orders WHERE MONTH(created_at) = MONTH(NOW()) AND status != 'cancelled'"
            ),
            'pending' => $this->count("status = 'pending'"),
            'paid'    => $this->count("status = 'paid'"),
        ];
    }

    // ── Etiquetas de estado ────────────────────
    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'pending'   => 'Pendiente de pago',
            'paid'      => 'Pago confirmado',
            'preparing' => 'En preparación',
            'shipped'   => 'Enviado',
            'delivered' => 'Entregado',
            'cancelled' => 'Cancelado',
            default     => ucfirst($status),
        };
    }

    public static function statusColor(string $status): string
    {
        return match ($status) {
            'pending'   => '#F57F17',
            'paid'      => '#1565C0',
            'preparing' => '#7B1FA2',
            'shipped'   => '#00838F',
            'delivered' => '#2E7D32',
            'cancelled' => '#C62828',
            default     => '#616161',
        };
    }
}
