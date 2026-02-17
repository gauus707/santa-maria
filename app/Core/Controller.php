<?php

declare(strict_types=1);

namespace App\Core;

use App\Middleware\AuthMiddleware;
use App\Middleware\AdminMiddleware;
use App\Middleware\CsrfMiddleware;

abstract class Controller
{
    protected Request  $request;
    protected Response $response;
    protected ?array   $currentUser = null;

    public function __construct(Request $request, Response $response)
    {
        $this->request  = $request;
        $this->response = $response;

        // Iniciar sesión si no está activa
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Cargar usuario de sesión si hay uno
        if (!empty($_SESSION['user'])) {
            $this->currentUser = $_SESSION['user'];
        }
    }

    // ── Proteger ruta: requiere login ──────────
    protected function requireAuth(): void
    {
        if (empty($this->currentUser)) {
            if ($this->request->isJson()) {
                $this->response->error('No autorizado. Por favor inicia sesión.', 401);
            }
            $_SESSION['redirect_after_login'] = $this->request->uri();
            $this->response->redirect('/login');
        }
    }

    // ── Proteger ruta: requiere rol admin ──────
    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (($this->currentUser['role'] ?? '') !== 'admin') {
            $this->response->abort(403, 'No tienes permisos para acceder a esta sección.');
        }
    }

    // ── CSRF: verificar token en POST ──────────
    protected function verifyCsrf(): void
    {
        $token   = $this->request->body('_csrf_token') ?? $this->request->header('X-CSRF-Token');
        $session = $_SESSION['csrf_token'] ?? '';

        if (!$token || !hash_equals($session, $token)) {
            $this->response->abort(403, 'Token CSRF inválido. Por favor recarga la página.');
        }
    }

    // ── Generar token CSRF ─────────────────────
    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // ── Input del CSRF para formularios ───────
    protected function csrfField(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . $this->csrfToken() . '">';
    }

    // ── Flash messages ─────────────────────────
    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }

    protected function getFlash(): array
    {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flash;
    }

    // ── Renderizar vista con datos comunes ──────
    protected function view(string $view, array $data = [], int $status = 200): void
    {
        // Inyectar datos globales disponibles en todas las vistas
        $data['currentUser'] = $this->currentUser;
        $data['flash']       = $this->getFlash();
        $data['csrfToken']   = $this->csrfToken();
        $data['appName']     = $_ENV['APP_NAME'] ?? 'Tienda Herbal Santa Maria';
        $data['appUrl']      = rtrim($_ENV['APP_URL'] ?? '', '/');

        $this->response->view($view, $data, $status);
    }
}
