<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array    $routes  = [];
    private Request  $request;
    private Response $response;

    public function __construct(Request $request, Response $response)
    {
        $this->request  = $request;
        $this->response = $response;
    }

    // ── Registro de rutas ──────────────────────
    public function get(string $path, string $handler):    void { $this->addRoute('GET',    $path, $handler); }
    public function post(string $path, string $handler):   void { $this->addRoute('POST',   $path, $handler); }
    public function put(string $path, string $handler):    void { $this->addRoute('PUT',    $path, $handler); }
    public function delete(string $path, string $handler): void { $this->addRoute('DELETE', $path, $handler); }

    private function addRoute(string $method, string $path, string $handler): void
    {
        $this->routes[] = [
            'method'  => $method,
            'path'    => $path,
            'handler' => $handler,
            'regex'   => $this->pathToRegex($path),
        ];
    }

    // Convierte /productos/{slug} → regex con grupos nombrados
    private function pathToRegex(string $path): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    // ── Despachar petición ─────────────────────
    public function dispatch(): void
    {
        $method = $this->request->method();
        $uri    = $this->request->uri();

        // Soporte para PUT/DELETE desde formularios HTML (_method)
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;

            if (preg_match($route['regex'], $uri, $matches)) {
                // Extraer parámetros de URL nombrados
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->request->setParams($params);

                [$controllerName, $action] = explode('@', $route['handler']);

                // Soporte para sub-namespaces: Api\ProductApiController
                $namespace = str_contains($controllerName, '\\')
                    ? 'App\\Controllers\\' . str_replace('/', '\\', $controllerName)
                    : 'App\\Controllers\\' . $controllerName;

                if (!class_exists($namespace)) {
                    $this->response->abort(500, "Controlador no encontrado: {$namespace}");
                    return;
                }

                $controller = new $namespace($this->request, $this->response);

                if (!method_exists($controller, $action)) {
                    $this->response->abort(500, "Método no encontrado: {$action}");
                    return;
                }

                $controller->$action();
                return;
            }
        }

        // Ninguna ruta coincidió → 404
        $this->response->abort(404, 'Página no encontrada');
    }
}
