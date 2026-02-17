<?php

declare(strict_types=1);

// ══════════════════════════════════════════════
//  FRONT CONTROLLER — Tienda Herbal Santa Maria
//  Punto de entrada único de toda la aplicación
// ══════════════════════════════════════════════

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH',  ROOT_PATH . '/app');
define('START_TIME', microtime(true));

// Autoloader de Composer
require ROOT_PATH . '/vendor/autoload.php';

// Cargar variables de entorno
$envFile = ROOT_PATH . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        if (str_contains($line, '=')) {
            [$key, $value] = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value, " \t\n\r\0\x0B\"'");
            putenv(trim($key) . '=' . trim($value, " \t\n\r\0\x0B\"'"));
        }
    }
}

// Modo debug
if ($_ENV['APP_DEBUG'] ?? false) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// Zona horaria Colombia
date_default_timezone_set('America/Bogota');

// Iniciar la aplicación
use App\Core\Application;

$app = new Application();
$app->run();
