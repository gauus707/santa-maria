<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index(): void
    {
        $productModel  = new Product();
        $categoryModel = new Category();

        $this->view('home.index', [
            'title'       => 'Productos Naturales y Orgánicos — Tienda Herbal Santa Maria',
            'bestsellers' => $productModel->getBestsellers(8),
            'categories'  => $categoryModel->getAllActive(),
            'newProducts' => $productModel->getCatalog([], 1, 4)['items'],
        ]);
    }

    public function about(): void
    {
        $this->view('home.about', ['title' => 'Nosotros — Santa Maria']);
    }

    public function contact(): void
    {
        $this->view('home.contact', ['title' => 'Contacto — Santa Maria']);
    }

    public function sendContact(): void
    {
        $this->verifyCsrf();
        // TODO: enviar email con PHPMailer
        $this->flash('success', '¡Gracias por escribirnos! Te responderemos pronto.');
        $this->response->redirect('/contacto');
    }
}
