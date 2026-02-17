<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    private Product  $productModel;
    private Category $categoryModel;

    public function __construct($request, $response)
    {
        parent::__construct($request, $response);
        $this->productModel  = new Product();
        $this->categoryModel = new Category();
    }

    // ── GET /productos ─────────────────────────
    public function index(): void
    {
        $filters = [
            'search'      => $this->request->query('q',           ''),
            'category_id' => $this->request->query('categoria',   ''),
            'price_min'   => $this->request->query('precio_min',  ''),
            'price_max'   => $this->request->query('precio_max',  ''),
            'invima'      => $this->request->query('invima',      ''),
            'in_stock'    => $this->request->query('en_stock',    ''),
            'order'       => $this->request->query('orden',       'newest'),
        ];

        $page    = (int) $this->request->query('pagina', 1);
        $catalog = $this->productModel->getCatalog($filters, $page);

        $this->view('products.index', [
            'title'      => 'Catálogo Herbal',
            'catalog'    => $catalog,
            'filters'    => $filters,
            'categories' => $this->categoryModel->getAllActive(),
        ]);
    }

    // ── GET /productos/{slug} ──────────────────
    public function show(): void
    {
        $slug    = $this->request->param('slug');
        $product = $this->productModel->getBySlug($slug);

        if (!$product) {
            $this->response->abort(404, 'Producto no encontrado.');
            return;
        }

        $related = $this->productModel->getRelated(
            (int) $product['category_id'],
            (int) $product['id']
        );

        $this->view('products.show', [
            'title'   => $product['name'] . ' — Tienda Herbal Santa Maria',
            'product' => $product,
            'related' => $related,
        ]);
    }

    // ── GET /categoria/{slug} ──────────────────
    public function byCategory(): void
    {
        $slug     = $this->request->param('slug');
        $category = $this->categoryModel->getBySlug($slug);

        if (!$category) {
            $this->response->abort(404, 'Categoría no encontrada.');
            return;
        }

        $page    = (int) $this->request->query('pagina', 1);
        $catalog = $this->productModel->getCatalog(
            ['category_id' => $category['id']],
            $page
        );

        $this->view('products.index', [
            'title'      => $category['name'] . ' — Productos Naturales',
            'catalog'    => $catalog,
            'filters'    => ['category_id' => $category['id']],
            'categories' => $this->categoryModel->getAllActive(),
            'category'   => $category,
        ]);
    }
}
