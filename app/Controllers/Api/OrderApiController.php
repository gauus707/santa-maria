<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Models\Order;
use App\Models\Cart;
use App\Controllers\Api\AuthApiController;

class OrderApiController extends Controller
{
    private Order $orderModel;
    private Cart  $cartModel;

    public function __construct($request, $response)
    {
        parent::__construct($request, $response);
        $this->orderModel = new Order();
        $this->cartModel  = new Cart();
    }

    private function requireAuth(): array
    {
        $token   = $this->request->bearerToken();
        $payload = $token ? AuthApiController::verifyToken($token) : false;
        if (!$payload) $this->response->error('No autorizado.', 401);
        return $payload;
    }

    // ── GET /api/v1/orders ─────────────────────
    public function index(): void
    {
        $user   = $this->requireAuth();
        $page   = (int) $this->request->query('pagina', 1);
        $orders = $this->orderModel->getUserOrders((int) $user['sub'], $page);
        $this->response->success($orders);
    }

    // ── POST /api/v1/orders ────────────────────
    public function store(): void
    {
        $user    = $this->requireAuth();
        $userId  = (int) $user['sub'];
        $summary = $this->cartModel->getSummary($userId);

        if (empty($summary['items'])) {
            $this->response->error('El carrito está vacío.', 422);
            return;
        }

        $shipping = [
            'name'           => $this->request->body('name', ''),
            'phone'          => $this->request->body('phone', ''),
            'address'        => $this->request->body('address', ''),
            'city'           => $this->request->body('city', ''),
            'payment_method' => $this->request->body('payment_method', 'mercadopago'),
        ];

        if (empty($shipping['address']) || empty($shipping['city'])) {
            $this->response->error('La dirección y ciudad de envío son requeridas.', 422);
            return;
        }

        $orderId = $this->orderModel->createFromCart($userId, $summary, $shipping);
        $this->cartModel->clearCart($userId);

        $order = $this->orderModel->getWithItems((int) $orderId);
        $this->response->success(['order' => $order], 'Pedido creado.', 201);
    }

    // ── GET /api/v1/orders/{id} ────────────────
    public function show(): void
    {
        $user    = $this->requireAuth();
        $orderId = (int) $this->request->param('id');
        $order   = $this->orderModel->getWithItems($orderId, (int) $user['sub']);

        if (!$order) {
            $this->response->error('Pedido no encontrado.', 404);
            return;
        }

        $this->response->success(['order' => $order]);
    }
}
