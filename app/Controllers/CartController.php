<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    private Cart    $cartModel;
    private Product $productModel;

    public function __construct($request, $response)
    {
        parent::__construct($request, $response);
        $this->cartModel    = new Cart();
        $this->productModel = new Product();
    }

    // ── GET /carrito ───────────────────────────
    public function index(): void
    {
        if ($this->currentUser) {
            $summary = $this->cartModel->getSummary((int) $this->currentUser['id']);
        } else {
            $summary = $this->getSessionCart();
        }

        $this->view('cart.index', [
            'title'   => 'Mi Carrito',
            'summary' => $summary,
        ]);
    }

    // ── POST /carrito/agregar ──────────────────
    public function add(): void
    {
        $this->verifyCsrf();

        $productId = (int) $this->request->body('product_id', 0);
        $qty       = max(1, (int) $this->request->body('quantity', 1));

        if ($productId <= 0) {
            $this->flash('error', 'Producto inválido.');
            $this->response->back();
            return;
        }

        // Verificar que el producto existe y tiene stock
        $product = $this->productModel->find($productId);
        if (!$product || !$product['is_active']) {
            $this->flash('error', 'Producto no disponible.');
            $this->response->back();
            return;
        }
        if ($product['stock'] < $qty) {
            $this->flash('error', "Solo hay {$product['stock']} unidades disponibles.");
            $this->response->back();
            return;
        }

        if ($this->currentUser) {
            $this->cartModel->addItem((int) $this->currentUser['id'], $productId, $qty);
        } else {
            $this->addToSessionCart($productId, $qty);
        }

        $this->flash('success', "'{$product['name']}' agregado al carrito.");
        $this->response->back();
    }

    // ── POST /carrito/actualizar ───────────────
    public function update(): void
    {
        $this->verifyCsrf();

        $itemId = (int) $this->request->body('item_id', 0);
        $qty    = (int) $this->request->body('quantity', 1);

        if ($this->currentUser) {
            $this->cartModel->updateQty($itemId, (int) $this->currentUser['id'], $qty);
        } else {
            $this->updateSessionCart($itemId, $qty);
        }

        $this->response->redirect('/carrito');
    }

    // ── POST /carrito/eliminar ─────────────────
    public function remove(): void
    {
        $this->verifyCsrf();

        $itemId = (int) $this->request->body('item_id', 0);

        if ($this->currentUser) {
            $this->cartModel->removeItem($itemId, (int) $this->currentUser['id']);
        } else {
            $this->removeFromSessionCart($itemId);
        }

        $this->flash('success', 'Producto eliminado del carrito.');
        $this->response->redirect('/carrito');
    }

    // ── POST /carrito/vaciar ───────────────────
    public function clear(): void
    {
        $this->verifyCsrf();

        if ($this->currentUser) {
            $this->cartModel->clearCart((int) $this->currentUser['id']);
        } else {
            unset($_SESSION['cart']);
        }

        $this->response->redirect('/carrito');
    }

    // ── Carrito en sesión (usuarios no logueados) ──
    private function getSessionCart(): array
    {
        $sessionItems = $_SESSION['cart'] ?? [];
        $items        = [];
        $subtotal     = 0;

        foreach ($sessionItems as $productId => $item) {
            $product = $this->productModel->find((int) $productId);
            if (!$product) continue;

            $lineSubtotal = $product['price'] * $item['quantity'];
            $subtotal    += $lineSubtotal;

            $items[] = [
                'id'         => $productId,
                'product_id' => $productId,
                'name'       => $product['name'],
                'slug'       => $product['slug'],
                'price'      => $product['price'],
                'quantity'   => $item['quantity'],
                'image_url'  => $product['image_url'],
                'subtotal'   => $lineSubtotal,
            ];
        }

        $shipping = $subtotal >= 150000 ? 0 : 12000;

        return [
            'items'    => $items,
            'count'    => array_sum(array_column($items, 'quantity')),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total'    => $subtotal + $shipping,
        ];
    }

    private function addToSessionCart(int $productId, int $qty): void
    {
        if (!isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] = ['product_id' => $productId, 'quantity' => 0];
        }
        $_SESSION['cart'][$productId]['quantity'] += $qty;
    }

    private function updateSessionCart(int $productId, int $qty): void
    {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId]['quantity'] = $qty;
        }
    }

    private function removeFromSessionCart(int $productId): void
    {
        unset($_SESSION['cart'][$productId]);
    }
}
