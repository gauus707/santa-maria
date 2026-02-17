<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Controllers\Api\AuthApiController;

class CartApiController extends Controller
{
    private Cart    $cartModel;
    private Product $productModel;

    public function __construct($request, $response)
    {
        parent::__construct($request, $response);
        $this->cartModel    = new Cart();
        $this->productModel = new Product();
    }

    private function requireAuth(): array
    {
        $token   = $this->request->bearerToken();
        $payload = $token ? AuthApiController::verifyToken($token) : false;
        if (!$payload) {
            $this->response->error('No autorizado.', 401);
        }
        return $payload;
    }

    // ── GET /api/v1/cart ───────────────────────
    public function index(): void
    {
        $user    = $this->requireAuth();
        $summary = $this->cartModel->getSummary((int) $user['sub']);
        $this->response->success($summary);
    }

    // ── POST /api/v1/cart/add ──────────────────
    public function add(): void
    {
        $user      = $this->requireAuth();
        $productId = (int) $this->request->body('product_id', 0);
        $qty       = max(1, (int) $this->request->body('quantity', 1));

        $product = $this->productModel->find($productId);
        if (!$product || !$product['is_active']) {
            $this->response->error('Producto no disponible.', 404);
            return;
        }
        if ($product['stock'] < $qty) {
            $this->response->error("Stock insuficiente. Disponible: {$product['stock']}", 422);
            return;
        }

        $this->cartModel->addItem((int) $user['sub'], $productId, $qty);
        $this->response->success($this->cartModel->getSummary((int) $user['sub']), 'Producto agregado al carrito.');
    }

    // ── PUT /api/v1/cart/{id} ──────────────────
    public function update(): void
    {
        $user   = $this->requireAuth();
        $itemId = (int) $this->request->param('id');
        $qty    = (int) $this->request->body('quantity', 1);

        $this->cartModel->updateQty($itemId, (int) $user['sub'], $qty);
        $this->response->success($this->cartModel->getSummary((int) $user['sub']), 'Carrito actualizado.');
    }

    // ── DELETE /api/v1/cart/{id} ───────────────
    public function remove(): void
    {
        $user   = $this->requireAuth();
        $itemId = (int) $this->request->param('id');
        $this->cartModel->removeItem($itemId, (int) $user['sub']);
        $this->response->success(null, 'Ítem eliminado.');
    }
}
