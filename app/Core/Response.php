<?php

declare(strict_types=1);

namespace App\Core;

class Response
{
    // ── Renderizar una vista HTML ──────────────
    public function view(string $view, array $data = [], int $status = 200): void
    {
        http_response_code($status);

        // Extraer variables para la vista
        extract($data, EXTR_SKIP);

        $viewFile = APP_PATH . '/Views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            $this->abort(500, "Vista no encontrada: {$view}");
            return;
        }

        // Iniciar buffer para capturar el contenido
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Renderizar dentro del layout
        $layoutFile = APP_PATH . '/Views/layouts/main.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    // ── Respuesta JSON (para API) ──────────────
    public function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // ── Respuesta API estándar ─────────────────
    public function success(mixed $data = null, string $message = 'OK', int $status = 200): void
    {
        $this->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    public function error(string $message, int $status = 400, array $errors = []): void
    {
        $this->json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
        ], $status);
    }

    // ── Redirecciones ──────────────────────────
    public function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    public function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($referer);
    }

    // ── Páginas de error ───────────────────────
    public function abort(int $code, string $message = ''): void
    {
        http_response_code($code);

        $messages = [
            400 => 'Solicitud incorrecta',
            401 => 'No autorizado',
            403 => 'Acceso prohibido',
            404 => 'Página no encontrada',
            405 => 'Método no permitido',
            422 => 'Datos no válidos',
            500 => 'Error interno del servidor',
        ];

        $title = $messages[$code] ?? 'Error';
        $msg   = $message ?: $title;

        // Si es petición API, responder JSON
        $isApi = str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/');
        if ($isApi) {
            $this->json(['success' => false, 'message' => $msg], $code);
            return;
        }

        // Página HTML de error
        echo "<!DOCTYPE html>
<html lang='es'>
<head>
  <meta charset='UTF-8'>
  <title>Error {$code} — Santa Maria</title>
  <style>
    body{font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;background:#F5F0E8;color:#3D2B1F}
    .box{text-align:center;padding:40px}
    h1{font-size:6rem;margin:0;color:#4A7C3F}
    h2{margin:0 0 16px;font-size:1.5rem}
    a{color:#4A7C3F;text-decoration:none;font-weight:bold}
  </style>
</head>
<body>
  <div class='box'>
    <h1>{$code}</h1>
    <h2>{$title}</h2>
    <p>{$msg}</p>
    <a href='/'>← Volver al inicio</a>
  </div>
</body>
</html>";
        exit;
    }
}
