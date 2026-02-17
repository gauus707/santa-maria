<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthApiController extends Controller
{
    private User $userModel;

    public function __construct($request, $response)
    {
        parent::__construct($request, $response);
        $this->userModel = new User();
    }

    // ── POST /api/v1/auth/register ─────────────
    public function register(): void
    {
        $data = [
            'name'     => trim($this->request->body('name', '')),
            'email'    => trim(strtolower($this->request->body('email', ''))),
            'password' => $this->request->body('password', ''),
            'phone'    => $this->request->body('phone', ''),
        ];

        $errors = $this->request->validate([
            'name'     => 'required|min:2|max:100',
            'email'    => 'required|email',
            'password' => 'required|min:8',
        ]);

        if ($this->userModel->emailExists($data['email'])) {
            $errors['email'][] = 'Este email ya está registrado.';
        }

        if (!empty($errors)) {
            $this->response->error('Datos inválidos.', 422, $errors);
            return;
        }

        $userId = $this->userModel->create($data);
        $user   = $this->userModel->safeData($this->userModel->find((int) $userId));

        $this->response->success([
            'user'  => $user,
            'token' => $this->generateToken($user),
        ], 'Usuario registrado correctamente.', 201);
    }

    // ── POST /api/v1/auth/login ────────────────
    public function login(): void
    {
        $email    = trim($this->request->body('email', ''));
        $password = $this->request->body('password', '');

        if (empty($email) || empty($password)) {
            $this->response->error('Email y contraseña son requeridos.', 400);
            return;
        }

        $user = $this->userModel->verifyCredentials($email, $password);
        if (!$user) {
            $this->response->error('Credenciales incorrectas.', 401);
            return;
        }

        $safeUser = $this->userModel->safeData($user);

        $this->response->success([
            'user'  => $safeUser,
            'token' => $this->generateToken($safeUser),
        ], 'Sesión iniciada correctamente.');
    }

    // ── POST /api/v1/auth/logout ───────────────
    public function logout(): void
    {
        // Con JWT stateless simplemente el cliente descarta el token
        // Para revocación real se agregaría a token_blacklist en BD
        $this->response->success(null, 'Sesión cerrada correctamente.');
    }

    // ── Generar JWT ────────────────────────────
    private function generateToken(array $user): string
    {
        $secret  = $_ENV['JWT_SECRET']  ?? 'secret_key';
        $expiry  = (int) ($_ENV['JWT_EXPIRY'] ?? 604800);

        $payload = [
            'iss'  => $_ENV['APP_URL'] ?? 'santa-maria',
            'iat'  => time(),
            'exp'  => time() + $expiry,
            'sub'  => $user['id'],
            'name' => $user['name'],
            'role' => $user['role'],
        ];

        return JWT::encode($payload, $secret, 'HS256');
    }

    // ── Verificar JWT (middleware para otras APIs) ──
    public static function verifyToken(string $token): array|false
    {
        try {
            $secret  = $_ENV['JWT_SECRET'] ?? 'secret_key';
            $decoded = JWT::decode($token, new Key($secret, 'HS256'));
            return (array) $decoded;
        } catch (\Exception $e) {
            return false;
        }
    }
}
