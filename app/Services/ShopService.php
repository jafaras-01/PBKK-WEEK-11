<?php

namespace App\Services;

use App\Models\UserModel;

class ShopService
{
    public const MAX_ATTEMPTS = 5;
    public const LOCKOUT_SEC  = 60;

    public function __construct(private readonly UserModel $users = new UserModel())
    {
    }

    /**
     * @return array{ok: bool, errors?: array<string, string>, user?: array}
     */
    public function registerCustomer(array $input): array
    {
        $nama            = trim((string) ($input['nama'] ?? ''));
        $email           = strtolower(trim((string) ($input['email'] ?? '')));
        $password        = (string) ($input['password'] ?? '');
        $passwordConfirm = (string) ($input['password_confirm'] ?? '');
        $telepon         = trim((string) ($input['telepon'] ?? ''));
        $alamat          = trim((string) ($input['alamat'] ?? ''));

        $errors = [];

        if ($nama === '' || mb_strlen($nama) < 3) {
            $errors['nama'] = 'Nama minimal terdiri dari 3 karakter.';
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        } elseif ($this->users->findByEmail($email) !== null) {
            $errors['email'] = 'Email sudah terdaftar. Silakan gunakan email lain.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Password minimal 8 karakter.';
        }

        if ($password !== $passwordConfirm) {
            $errors['password_confirm'] = 'Konfirmasi password tidak cocok.';
        }

        if ($errors !== []) {
            return ['ok' => false, 'errors' => $errors];
        }

        $id = $this->users->insert([
            'nama'          => $nama,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'telepon'       => $telepon !== '' ? $telepon : null,
            'alamat'        => $alamat !== '' ? $alamat : null,
            'role'          => 'customer',
        ], true);

        return [
            'ok'   => true,
            'user' => $this->users->find($id),
        ];
    }

    /**
     * @return array{ok: bool, message?: string, throttled?: bool, user?: array}
     */
    public function attemptLogin(string $email, string $password, string $ipAddress): array
    {
        $normalizedEmail = strtolower(trim($email));
        $cacheKey        = 'login_attempts_' . md5($normalizedEmail . '|' . $ipAddress);
        $cache           = cache();
        $attempts        = (int) ($cache->get($cacheKey) ?? 0);

        if ($attempts >= self::MAX_ATTEMPTS) {
            return [
                'ok'        => false,
                'throttled' => true,
                'message'   => 'Terlalu banyak percobaan gagal. Coba lagi dalam 1 menit.',
            ];
        }

        $user = $this->users->findByEmail($normalizedEmail);
        if ($user === null || ! password_verify($password, (string) $user['password_hash'])) {
            $cache->save($cacheKey, $attempts + 1, self::LOCKOUT_SEC);

            return [
                'ok'      => false,
                'message' => 'Email atau password salah.',
            ];
        }

        $cache->delete($cacheKey);

        return [
            'ok'   => true,
            'user' => $user,
        ];
    }
}
