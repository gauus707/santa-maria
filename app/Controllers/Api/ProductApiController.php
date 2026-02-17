<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Controllers\Api\AuthApiController;

class ProductApiController extends Controller
{
    private Product $productModel;

    public function __construct($request, $response)
    {
        parent::__construct($request, $response);
        $this->productModel = new Product();
    }

    // ── GET /api/v1/products ───────────────────
    public function index(): void
    {
        $filters = [
            'search'      => $this->request->query('q', ''),
            'category_id' => $this->request->query('categoria', ''),
            'indima'      => $this->request->query('indima', ''),
            'price_min'   => $this->request->query('precio_min', ''),
            'price_max'   => $this->request->query('precio_max', ''),
            'order'       => $this->request->query('orden', 'newest'),
        ];
        $page    = (int) $this->request->query('pagina', 1);
        $perPage = min(50, (int) $this->request->query('per_page', 12));

        $result = $this->productModel->getCatalog($filters, $page, $perPage);
        $this->response->success($result);
    }

    // ── GET /api/v1/products/{id} ──────────────
    public function show(): void
    {
        $id      = (int) $this->request->param('id');
        $product = $this->productModel->find($id);

        if (!$product || !$product['is_active']) {
            $this->response->error('Producto no encontrado.', 404);
            return;
        }

        $related = $this->productModel->getRelated(
            (int) $product['category_id'],
            $id, 4
        );

        $this->response->success([
            'product' => $product,
            'related' => $related,
        ]);
    }

    // ── POST /api/v1/products ──────────────────
    public function store(): void
    {
        $this->requireApiAdmin();

        $data = $this->request->body();
        $errors = $this->request->validate([
            'name'        => 'required|min:2|max:150',
            'price'       => 'required|numeric',
            'category_id' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            $this->response->error('Datos inválidos.', 422, $errors);
            return;
        }

        $id = $this->productModel->create($data);
        $this->response->success(['id' => $id], 'Producto creado.', 201);
    }

    // ── PUT /api/v1/products/{id} ──────────────
    public function update(): void
    {
        $this->requireApiAdmin();

        $id   = (int) $this->request->param('id');
        $data = $this->request->body();

        if (!$this->productModel->find($id)) {
            $this->response->error('Producto no encontrado.', 404);
            return;
        }

        $this->productModel->update($id, $data);
        $this->response->success(null, 'Producto actualizado.');
    }

    // ── DELETE /api/v1/products/{id} ───────────
    public function destroy(): void
    {
        $this->requireApiAdmin();

        $id = (int) $this->request->param('id');
        $this->productModel->delete($id);
        $this->response->success(null, 'Producto eliminado.');
    }

    // ── Verificar autenticación JWT y rol admin ─
    private function requireApiAdmin(): void
    {
        $token   = $this->request->bearerToken();
        $payload = $token ? AuthApiController::verifyToken($token) : false;

        if (!$payload) {
            $this->response->error('No autorizado.', 401);
        }
        if (($payload['role'] ?? '') !== 'admin') {
            $this->response->error('Acceso prohibido. Se requiere rol administrador.', 403);
        }
    }
}
