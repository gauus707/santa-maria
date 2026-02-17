<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    // ── Crear usuario ──────────────────────────
    public function create(array $data): int|string
    {
        return $this->db->insert(
            "INSERT INTO users (name, email, password, phone, address, role, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['name'],
                $data['email'],
                password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]),
                $data['phone']   ?? null,
                $data['address'] ?? null,
                $data['role']    ?? 'customer',
                $this->now(),
            ]
        );
    }

    // ── Verificar credenciales ─────────────────
    public function verifyCredentials(string $email, string $password): array|false
    {
        $user = $this->findBy('email', $email);
        if (!$user) return false;
        if (!password_verify($password, $user['password'])) return false;
        return $user;
    }

    // ── Actualizar perfil ──────────────────────
    public function updateProfile(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE users SET name = ?, phone = ?, address = ?, updated_at = ? WHERE id = ?",
            [$data['name'], $data['phone'], $data['address'], $this->now(), $id]
        );
    }

    // ── Cambiar contraseña ─────────────────────
    public function changePassword(int $id, string $newPassword): int
    {
        return $this->db->execute(
            "UPDATE users SET password = ?, updated_at = ? WHERE id = ?",
            [password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]), $this->now(), $id]
        );
    }

    // ── Crear token de recuperación ────────────
    public function createResetToken(string $email): string|false
    {
        $user = $this->findBy('email', $email);
        if (!$user) return false;

        // Invalidar tokens anteriores
        $this->db->execute(
            "DELETE FROM password_resets WHERE email = ?",
            [$email]
        );

        $token = bin2hex(random_bytes(32));
        $this->db->insert(
            "INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)",
            [$email, hash('sha256', $token), date('Y-m-d H:i:s', strtotime('+1 hour'))]
        );

        return $token;
    }

    // ── Verificar token de recuperación ───────
    public function verifyResetToken(string $token): array|false
    {
        return $this->db->fetchOne(
            "SELECT * FROM password_resets
             WHERE token = ? AND expires_at > NOW() LIMIT 1",
            [hash('sha256', $token)]
        );
    }

    // ── Eliminar token de recuperación ────────
    public function deleteResetToken(string $token): void
    {
        $this->db->execute(
            "DELETE FROM password_resets WHERE token = ?",
            [hash('sha256', $token)]
        );
    }

    // ── ¿Email ya registrado? ──────────────────
    public function emailExists(string $email): bool
    {
        return (bool) $this->findBy('email', $email);
    }

    // ── Datos seguros para la sesión (sin password) ──
    public function safeData(array $user): array
    {
        unset($user['password']);
        return $user;
    }

    // ── Todos los usuarios (admin) ─────────────
    public function getAll(int $page = 1): array
    {
        return $this->paginate('', [], $page, 20, 'created_at DESC');
    }
}
