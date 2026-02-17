<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    private User $userModel;

    public function __construct($request, $response)
    {
        parent::__construct($request, $response);
        $this->userModel = new User();
    }

    // ── GET /login ─────────────────────────────
    public function showLogin(): void
    {
        if ($this->currentUser) {
            $this->response->redirect('/');
        }
        $this->view('auth.login', ['title' => 'Iniciar Sesión']);
    }

    // ── POST /login ────────────────────────────
    public function login(): void
    {
        $this->verifyCsrf();

        $email    = trim($this->request->body('email', ''));
        $password = $this->request->body('password', '');

        // Validación básica
        if (empty($email) || empty($password)) {
            $this->flash('error', 'Por favor ingresa tu email y contraseña.');
            $this->response->redirect('/login');
            return;
        }

        // Verificar intentos fallidos (rate limiting básico)
        $attemptsKey = 'login_attempts_' . md5($email);
        $attempts    = (int) ($_SESSION[$attemptsKey] ?? 0);
        if ($attempts >= 5) {
            $this->flash('error', 'Demasiados intentos fallidos. Espera 15 minutos.');
            $this->response->redirect('/login');
            return;
        }

        // Verificar credenciales
        $user = $this->userModel->verifyCredentials($email, $password);
        if (!$user) {
            $_SESSION[$attemptsKey] = $attempts + 1;
            $this->flash('error', 'Email o contraseña incorrectos.');
            $this->response->redirect('/login');
            return;
        }

        // Limpiar intentos y crear sesión
        unset($_SESSION[$attemptsKey]);
        $_SESSION['user'] = $this->userModel->safeData($user);
        session_regenerate_id(true);

        // Redirigir a la URL guardada o al home
        $redirect = $_SESSION['redirect_after_login'] ?? '/';
        unset($_SESSION['redirect_after_login']);

        $this->response->redirect($redirect);
    }

    // ── GET /registro ──────────────────────────
    public function showRegister(): void
    {
        if ($this->currentUser) {
            $this->response->redirect('/');
        }
        $this->view('auth.register', ['title' => 'Crear Cuenta']);
    }

    // ── POST /registro ─────────────────────────
    public function register(): void
    {
        $this->verifyCsrf();

        $data = [
            'name'     => trim($this->request->body('name', '')),
            'email'    => trim(strtolower($this->request->body('email', ''))),
            'password' => $this->request->body('password', ''),
            'phone'    => trim($this->request->body('phone', '')),
        ];

        // Validación
        $errors = $this->request->validate([
            'name'     => 'required|min:2|max:100',
            'email'    => 'required|email',
            'password' => 'required|min:8',
        ]);

        if ($this->userModel->emailExists($data['email'])) {
            $errors['email'][] = 'Este email ya está registrado.';
        }

        if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{8,}$/', $data['password'])) {
            $errors['password'][] = 'La contraseña debe tener mínimo 8 caracteres, una mayúscula y un número.';
        }

        if (!empty($errors)) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_old']    = $data;
            $this->response->redirect('/registro');
            return;
        }

        $userId = $this->userModel->create($data);
        $user   = $this->userModel->find((int) $userId);

        $_SESSION['user'] = $this->userModel->safeData($user);
        session_regenerate_id(true);

        $this->flash('success', '¡Bienvenido/a a Tienda Herbal Santa Maria! Tu cuenta fue creada.');
        $this->response->redirect('/');
    }

    // ── GET /logout ────────────────────────────
    public function logout(): void
    {
        session_destroy();
        session_start();
        session_regenerate_id(true);
        $this->response->redirect('/login');
    }

    // ── GET /recuperar-clave ───────────────────
    public function showForgot(): void
    {
        $this->view('auth.forgot', ['title' => 'Recuperar Contraseña']);
    }

    // ── POST /recuperar-clave ──────────────────
    public function forgotPassword(): void
    {
        $this->verifyCsrf();
        $email = trim(strtolower($this->request->body('email', '')));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Ingresa un email válido.');
            $this->response->redirect('/recuperar-clave');
            return;
        }

        $token = $this->userModel->createResetToken($email);

        // Siempre mostrar mensaje genérico (no revelar si el email existe)
        $this->flash('success', 'Si ese email está registrado, recibirás un enlace para recuperar tu contraseña.');

        // Enviar email si existe el token
        if ($token) {
            $resetUrl = ($_ENV['APP_URL'] ?? '') . '/restablecer-clave/' . $token;
            // TODO: EmailService::sendPasswordReset($email, $resetUrl);
            // Por ahora lo mostramos en desarrollo
            if ($_ENV['APP_DEBUG'] ?? false) {
                $this->flash('info', "URL de reset (DEBUG): {$resetUrl}");
            }
        }

        $this->response->redirect('/recuperar-clave');
    }

    // ── GET /restablecer-clave/{token} ─────────
    public function showReset(): void
    {
        $token  = $this->request->param('token');
        $record = $this->userModel->verifyResetToken($token);

        if (!$record) {
            $this->flash('error', 'El enlace es inválido o ha expirado.');
            $this->response->redirect('/recuperar-clave');
            return;
        }

        $this->view('auth.reset', ['title' => 'Nueva Contraseña', 'token' => $token]);
    }

    // ── POST /restablecer-clave/{token} ────────
    public function resetPassword(): void
    {
        $this->verifyCsrf();
        $token    = $this->request->param('token');
        $password = $this->request->body('password', '');
        $confirm  = $this->request->body('password_confirm', '');

        $record = $this->userModel->verifyResetToken($token);
        if (!$record) {
            $this->flash('error', 'El enlace es inválido o ha expirado.');
            $this->response->redirect('/recuperar-clave');
            return;
        }

        if ($password !== $confirm) {
            $this->flash('error', 'Las contraseñas no coinciden.');
            $this->response->redirect('/restablecer-clave/' . $token);
            return;
        }

        if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
            $this->flash('error', 'La contraseña debe tener mínimo 8 caracteres, una mayúscula y un número.');
            $this->response->redirect('/restablecer-clave/' . $token);
            return;
        }

        $user = $this->userModel->findBy('email', $record['email']);
        $this->userModel->changePassword((int) $user['id'], $password);
        $this->userModel->deleteResetToken($token);

        $this->flash('success', 'Tu contraseña fue actualizada. Ya puedes iniciar sesión.');
        $this->response->redirect('/login');
    }
}
