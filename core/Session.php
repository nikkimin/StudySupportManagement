<?php
class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            if (!headers_sent()) {
                ini_set('session.gc_maxlifetime', (string)SESSION_LIFETIME);
                session_set_cookie_params([
                    'lifetime' => SESSION_LIFETIME,
                    'path'     => '/',
                    'secure'   => false,
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }
            @session_start();
        }
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_unset();
            session_destroy();
        }
    }

    public static function flash(string $key, string $message): void
    {
        $_SESSION['_flash'][$key] = $message;
    }

    public static function getFlash(string $key): ?string
    {
        $msg = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $msg;
    }

    public static function hasFlash(string $key): bool
    {
        return isset($_SESSION['_flash'][$key]);
    }

    public static function flashOld(array $data): void
    {
        $_SESSION['_old_input'] = $data;
    }

    public static function generateCsrf(): string
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION[CSRF_TOKEN_NAME] = $token;
        return $token;
    }

    public static function verifyCsrf(string $token): bool
    {
        $stored = $_SESSION[CSRF_TOKEN_NAME] ?? '';
        if ($stored === '' || $token === '') {
            return false;
        }
        return hash_equals($stored, $token);
    }

    public static function login(array $user): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        self::set('user_id',     $user['id']);
        self::set('user_name',   $user['full_name']);
        self::set('user_email',  $user['email']);
        self::set('user_role',   $user['role']);
        self::set('user_avatar', $user['avatar'] ?? null);
    }

    public static function refreshUser(array $user): void
    {
        if (isset($user['full_name'])) {
            self::set('user_name', $user['full_name']);
        }
        if (isset($user['email'])) {
            self::set('user_email', $user['email']);
        }
        if (isset($user['role'])) {
            self::set('user_role', $user['role']);
        }
        if (array_key_exists('avatar', $user)) {
            self::set('user_avatar', $user['avatar']);
        }
    }

    public static function logout(): void
    {
        self::destroy();
    }

    public static function isLoggedIn(): bool
    {
        return self::has('user_id');
    }

    public static function currentUser(): array
    {
        return [
            'id'        => self::get('user_id'),
            'name'      => self::get('user_name'),
            'full_name' => self::get('user_name'),
            'email'     => self::get('user_email'),
            'role'      => self::get('user_role'),
            'avatar'    => self::get('user_avatar'),
        ];
    }

    public static function getCurrentUser(): array
    {
        return self::currentUser();
    }
}
