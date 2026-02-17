<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\User;
use App\Models\Order;

class UserController extends Controller
{
    private User $userModel;
    private Order $orderModel;
    private Database $db;

    public function __construct($request, $response)
    {
        parent::__construct($request, $response);
        $this->userModel = new User();
        $this->orderModel = new Order();
        $this->db = Database::getInstance();
        
        // Verificar que el usuario esté autenticado
        if (!$this->isLoggedIn()) {
            $this->response->redirect('/login');
            exit;
        }
    }

    // ── GET /mi-perfil ─────────────────────────
    public function profile(): void
    {
        $userId = $_SESSION['user_id'];
        $user = $this->userModel->findById($userId);
        $orders = $this->orderModel->getUserOrders($userId, 10);
        $purchasedProducts = $this->getPurchasedProducts($userId);
        $favorites = $this->getFavorites($userId);
        $stats = $this->getUserStats($userId);

        $this->view('user.dashboard', [
            'title' => 'Mi Panel — Santa Maria',
            'user' => $user,
            'orders' => $orders,
            'purchased_products' => $purchasedProducts,
            'favorites' => $favorites,
            'stats' => $stats
        ]);
    }

    // ── POST /mi-perfil ────────────────────────
    public function updateProfile(): void
    {
        $this->verifyCsrf();
        
        $userId = $_SESSION['user_id'];
        $data = [
            'name' => $this->request->post('name', ''),
            'phone' => $this->request->post('phone', ''),
            'address' => $this->request->post('address', ''),
            'city' => $this->request->post('city', ''),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Validaciones básicas
        if (empty($data['name'])) {
            $this->flash('error', 'El nombre es obligatorio');
            $this->response->redirect('/mi-perfil');
            return;
        }

        // Actualizar usuario
        $this->userModel->update($userId, $data);
        
        $this->flash('success', '¡Perfil actualizado correctamente!');
        $this->response->redirect('/mi-perfil');
    }

    // ── GET /mis-favoritos ─────────────────────
    public function favorites(): void
    {
        // TODO: Implementar sistema de favoritos
        $this->view('user.favorites', [
            'title' => 'Mis Favoritos — Santa Maria',
            'favorites' => [] // Array vacío por ahora
        ]);
    }

    // ── Verificar si el usuario está logueado ─────
    private function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    // ── Obtener productos comprados ─────────────────
    private function getPurchasedProducts(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT oi.*, p.name, p.image_url, o.created_at as purchase_date
             FROM order_items oi
             LEFT JOIN products p ON oi.product_id = p.id
             LEFT JOIN orders o ON oi.order_id = o.id
             WHERE o.user_id = ? AND o.status = 'delivered'
             ORDER BY o.created_at DESC
             LIMIT 20",
            [$userId]
        );
    }

    // ── Obtener favoritos del usuario ─────────────────
    private function getFavorites(int $userId): array
    {
        // TODO: Implementar cuando se cree la tabla de favoritos
        return [];
    }

    // ── Obtener estadísticas del usuario ───────────────
    private function getUserStats(int $userId): array
    {
        $stats = [];
        
        // Total de pedidos
        $result = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM orders WHERE user_id = ?",
            [$userId]
        );
        $stats['total_orders'] = (int)($result['count'] ?? 0);
        
        // Total gastado
        $result = $this->db->fetchOne(
            "SELECT SUM(total) as total FROM orders WHERE user_id = ? AND status = 'delivered'",
            [$userId]
        );
        $stats['total_spent'] = (float)($result['total'] ?? 0);
        
        // Productos comprados
        $result = $this->db->fetchOne(
            "SELECT SUM(oi.quantity) as total
             FROM order_items oi
             LEFT JOIN orders o ON oi.order_id = o.id
             WHERE o.user_id = ? AND o.status = 'delivered'",
            [$userId]
        );
        $stats['products_purchased'] = (int)($result['total'] ?? 0);
        
        // Favoritos (temporal)
        $stats['favorites_count'] = 0;
        
        return $stats;
    }

    // ── Obtener label de estado ───────────────────────
    private function getStatusLabel(string $status): string
    {
        return match($status) {
            'pending' => 'Pendiente',
            'paid' => 'Pagado',
            'preparing' => 'En Preparación',
            'shipped' => 'Enviado',
            'delivered' => 'Entregado',
            'cancelled' => 'Cancelado',
            default => 'Desconocido'
        };
    }
}
