<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
    private array $params = [];

    public function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function uri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        // Quitar el base path si la app está en subdirectorio
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if ($base && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }

        return '/' . ltrim($uri, '/') ?: '/';
    }

    // Parámetros de la URL (extraídos por el Router)
    public function setParams(array $params): void { $this->params = $params; }
    public function param(string $key, mixed $default = null): mixed
    {
        return $this->params[$key] ?? $default;
    }

    // Datos del cuerpo de la petición
    public function body(string $key = null, mixed $default = null): mixed
    {
        $data = $_POST;

        // Si es JSON, decodificar
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (str_contains($contentType, 'application/json')) {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true) ?? [];
        }

        if ($key === null) return $data;
        return $data[$key] ?? $default;
    }

    // Parámetros GET
    public function query(string $key = null, mixed $default = null): mixed
    {
        if ($key === null) return $_GET;
        return $_GET[$key] ?? $default;
    }

    // Archivos subidos
    public function file(string $key): array|null
    {
        return $_FILES[$key] ?? null;
    }

    // Cabeceras HTTP
    public function header(string $key): ?string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $key));
        return $_SERVER[$key] ?? null;
    }

    // Token Bearer de Authorization
    public function bearerToken(): ?string
    {
        $auth = $this->header('Authorization')
            ?? ($_SERVER['HTTP_AUTHORIZATION'] ?? null);
        if ($auth && preg_match('/Bearer\s+(.+)/i', $auth, $m)) {
            return $m[1];
        }
        return null;
    }

    // ¿Petición AJAX / API?
    public function isJson(): bool
    {
        return str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')
            || str_contains($_SERVER['HTTP_ACCEPT']   ?? '', 'application/json');
    }

    // IP del cliente
    public function ip(): string
    {
        return $_SERVER['HTTP_X_FORWARDED_FOR']
            ?? $_SERVER['REMOTE_ADDR']
            ?? '0.0.0.0';
    }

    // Validación básica de inputs
    public function validate(array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $rule) {
            $value = $this->body($field);
            $ruleList = explode('|', $rule);

            foreach ($ruleList as $r) {
                if ($r === 'required' && empty($value)) {
                    $errors[$field][] = "El campo {$field} es obligatorio.";
                }
                if (str_starts_with($r, 'min:')) {
                    $min = (int) substr($r, 4);
                    if (strlen((string)$value) < $min) {
                        $errors[$field][] = "El campo {$field} debe tener mínimo {$min} caracteres.";
                    }
                }
                if (str_starts_with($r, 'max:')) {
                    $max = (int) substr($r, 4);
                    if (strlen((string)$value) > $max) {
                        $errors[$field][] = "El campo {$field} no puede superar {$max} caracteres.";
                    }
                }
                if ($r === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = "El campo {$field} debe ser un email válido.";
                }
                if ($r === 'numeric' && !is_numeric($value)) {
                    $errors[$field][] = "El campo {$field} debe ser numérico.";
                }
            }
        }
        return $errors;
    }
}
