<?php

namespace App\Services;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuthSession
{
    public const SESSION_KEY       = 'shopease_auth';
    public const REMEMBER_COOKIE   = 'shopease_remember';
    public const IDLE_TIMEOUT_SEC  = 1800;   // 30 menit
    public const MAX_LIFETIME_SEC  = 28800;  // 8 jam
    public const REMEMBER_DAYS_SEC = 2592000; // 30 hari

    public function __construct(private readonly UserModel $users = new UserModel())
    {
    }

    public function login(array $user, bool $remember = false, ?ResponseInterface $response = null): void
    {
        $session = session();
        $session->regenerate(true);

        $now = time();
        $session->set(self::SESSION_KEY, [
            'id_user'       => (int) $user['id_user'],
            'nama'          => $user['nama'],
            'email'         => $user['email'],
            'role'          => $user['role'],
            'pw_sig'        => hash('sha256', (string) $user['password_hash']),
            'created_at'    => $now,
            'last_activity' => $now,
        ]);

        if ($remember && $user['role'] === 'customer' && $response !== null) {
            $this->issueRememberCookie($user, $response);
        }
    }

    public function currentUser(?ResponseInterface $response = null): ?array
    {
        $session = session();
        $data    = $session->get(self::SESSION_KEY);

        if (! is_array($data)) {
            return $this->restoreFromRememberCookie($response);
        }

        $now = time();
        if (
            ($now - ($data['last_activity'] ?? 0)) > self::IDLE_TIMEOUT_SEC ||
            ($now - ($data['created_at'] ?? 0)) > self::MAX_LIFETIME_SEC
        ) {
            $this->logout($response);
            return null;
        }

        $user = $this->users->find($data['id_user'] ?? 0);
        if (! is_array($user)) {
            $this->logout($response);
            return null;
        }

        // Invalidasi jika password atau role berubah sejak sesi dibuat
        $currentSig = hash('sha256', (string) $user['password_hash']);
        if ($currentSig !== ($data['pw_sig'] ?? '') || $user['role'] !== ($data['role'] ?? '')) {
            $this->logout($response);
            return null;
        }

        $data['last_activity'] = $now;
        $session->set(self::SESSION_KEY, $data);

        return $user;
    }

    public function logout(?ResponseInterface $response = null): void
    {
        $session = session();
        $session->remove(self::SESSION_KEY);
        $session->regenerate(true);

        if ($response !== null) {
            $response->deleteCookie(self::REMEMBER_COOKIE);
        }
    }

    public function homePathForRole(string $role): string
    {
        return match ($role) {
            'admin'    => '/admin',
            'operator' => '/operator',
            default    => '/account',
        };
    }

    private function issueRememberCookie(array $user, ResponseInterface $response): void
    {
        $key = (string) env('encryption.key', '');
        if ($key === '') {
            return;
        }

        $expires = time() + self::REMEMBER_DAYS_SEC;
        $payload = $user['id_user'] . '|' . $expires . '|' . hash('sha256', (string) $user['password_hash']);
        $mac     = hash_hmac('sha256', $payload, $key);
        $token   = base64_encode($payload . '|' . $mac);

        $response->setCookie(self::REMEMBER_COOKIE, $token, self::REMEMBER_DAYS_SEC, '', '/', '', false, true, 'Lax');
    }

    private function restoreFromRememberCookie(?ResponseInterface $response = null): ?array
    {
        $key = (string) env('encryption.key', '');
        $raw = service('request')->getCookie(self::REMEMBER_COOKIE);

        if ($key === '' || ! is_string($raw) || $raw === '') {
            return null;
        }

        $decoded = base64_decode($raw, true);
        if ($decoded === false) {
            return null;
        }

        $parts = explode('|', $decoded);
        if (count($parts) !== 4) {
            return null;
        }

        [$idUser, $expires, $pwSig, $mac] = $parts;
        if ((int) $expires < time()) {
            return null;
        }

        $expectedMac = hash_hmac('sha256', "{$idUser}|{$expires}|{$pwSig}", $key);
        if (! hash_equals($expectedMac, $mac)) {
            return null;
        }

        $user = $this->users->find((int) $idUser);
        if (! is_array($user) || $user['role'] !== 'customer') {
            return null;
        }

        if (! hash_equals(hash('sha256', (string) $user['password_hash']), $pwSig)) {
            return null;
        }

        $this->login($user, false, $response);
        return $user;
    }
}
