<?php

declare(strict_types=1);

namespace App\Core;

class Application
{
    private Router   $router;
    private Request  $request;
    private Response $response;

    public function __construct()
    {
        $this->request  = new Request();
        $this->response = new Response();
        $this->router   = new Router($this->request, $this->response);

        $this->registerRoutes();
    }

    // ─────────────────────────────────────────
    //  Registrar todas las rutas de la aplicación
    // ─────────────────────────────────────────
    private function registerRoutes(): void
    {
        $r = $this->router;

        // ── Sitio público ──────────────────────
        $r->get('/',                          'HomeController@index');
        $r->get('/nosotros',                  'HomeController@about');
        $r->get('/contacto',                  'HomeController@contact');
        $r->post('/contacto',                 'HomeController@sendContact');

        // ── Autenticación ──────────────────────
        $r->get('/login',                     'AuthController@showLogin');
        $r->post('/login',                    'AuthController@login');
        $r->get('/registro',                  'AuthController@showRegister');
        $r->post('/registro',                 'AuthController@register');
        $r->get('/logout',                    'AuthController@logout');
        $r->get('/recuperar-clave',           'AuthController@showForgot');
        $r->post('/recuperar-clave',          'AuthController@forgotPassword');
        $r->get('/restablecer-clave/{token}', 'AuthController@showReset');
        $r->post('/restablecer-clave/{token}','AuthController@resetPassword');

        // ── Catálogo de productos ──────────────
        $r->get('/productos',                 'ProductController@index');
        $r->get('/productos/{slug}',          'ProductController@show');
        $r->get('/categoria/{slug}',          'ProductController@byCategory');

        // ── Carrito ────────────────────────────
        $r->get('/carrito',                   'CartController@index');
        $r->post('/carrito/agregar',          'CartController@add');
        $r->post('/carrito/actualizar',       'CartController@update');
        $r->post('/carrito/eliminar',         'CartController@remove');
        $r->post('/carrito/vaciar',           'CartController@clear');

        // ── Checkout ───────────────────────────
        $r->get('/checkout',                  'CheckoutController@index');
        $r->post('/checkout/procesar',        'CheckoutController@process');
        $r->get('/checkout/confirmacion/{id}','CheckoutController@confirmation');

        // ── Pedidos (usuario autenticado) ──────
        $r->get('/mis-pedidos',               'OrderController@index');
        $r->get('/mis-pedidos/{id}',          'OrderController@show');

        // ── Perfil de usuario ──────────────────
        $r->get('/mi-perfil',                 'UserController@profile');
        $r->post('/mi-perfil',                'UserController@updateProfile');
        $r->get('/mis-favoritos',             'UserController@favorites');

        // ── Blog herbal ────────────────────────
        $r->get('/blog',                      'BlogController@index');
        $r->get('/blog/{slug}',               'BlogController@show');

        // ── Panel Administrador ────────────────
        $r->get('/admin',                     'AdminController@dashboard');
        $r->get('/admin/productos',           'AdminController@products');
        $r->get('/admin/productos/crear',     'AdminController@createProduct');
        $r->post('/admin/productos/crear',    'AdminController@storeProduct');
        $r->get('/admin/productos/editar/{id}','AdminController@editProduct');
        $r->post('/admin/productos/editar/{id}','AdminController@updateProduct');
        $r->post('/admin/productos/eliminar/{id}','AdminController@deleteProduct');
        $r->get('/admin/pedidos',             'AdminController@orders');
        $r->post('/admin/pedidos/{id}/estado','AdminController@updateOrderStatus');
        $r->get('/admin/usuarios',            'AdminController@users');
        $r->get('/admin/blog',                'AdminController@blog');
        $r->post('/admin/blog/crear',         'AdminController@storeBlog');

        // ── API REST v1 ────────────────────────
        $r->get('/api/v1/products',           'Api\ProductApiController@index');
        $r->get('/api/v1/products/{id}',      'Api\ProductApiController@show');
        $r->post('/api/v1/products',          'Api\ProductApiController@store');
        $r->put('/api/v1/products/{id}',      'Api\ProductApiController@update');
        $r->delete('/api/v1/products/{id}',   'Api\ProductApiController@destroy');

        $r->post('/api/v1/auth/register',     'Api\AuthApiController@register');
        $r->post('/api/v1/auth/login',        'Api\AuthApiController@login');
        $r->post('/api/v1/auth/logout',       'Api\AuthApiController@logout');

        $r->get('/api/v1/cart',               'Api\CartApiController@index');
        $r->post('/api/v1/cart/add',          'Api\CartApiController@add');
        $r->put('/api/v1/cart/{id}',          'Api\CartApiController@update');
        $r->delete('/api/v1/cart/{id}',       'Api\CartApiController@remove');

        $r->get('/api/v1/orders',             'Api\OrderApiController@index');
        $r->post('/api/v1/orders',            'Api\OrderApiController@store');
        $r->get('/api/v1/orders/{id}',        'Api\OrderApiController@show');

        $r->post('/api/v1/payments/webhook',  'Api\PaymentApiController@webhook');
        $r->post('/api/v1/payments/create',   'Api\PaymentApiController@create');
    }

    public function run(): void
    {
        $this->router->dispatch();
    }
}
