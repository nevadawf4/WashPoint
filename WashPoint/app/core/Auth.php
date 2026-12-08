<?php
// Pusat logika sesi login. Controller lain cukup memakai Auth::check(), Auth::user(), Auth::id().
class Auth
{
    const COOKIE = 'wp_remember';

    public static function check()
    {
        return !empty($_SESSION['user']);
    }

    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id()
    {
        return $_SESSION['user']['id'] ?? null;
    }

    // Halaman tujuan sesuai role (lihat ROLE_HOME di config.php)
    public static function homeFor($role)
    {
        return ROLE_HOME[$role] ?? '';
    }

    public static function login(array $user, $remember = false)
    {
        session_regenerate_id(true);           // cegah session fixation
        unset($_SESSION['_csrf']);              // token CSRF baru untuk sesi baru
        $_SESSION['user'] = ['id' => (int)$user['id'], 'nama' => $user['nama'], 'role' => $user['role']];
        if ($remember) {
            self::issueRememberToken((int)$user['id']);
        }
    }

    public static function logout()
    {
        if (!empty($_COOKIE[self::COOKIE])) {
            $selector = explode(':', $_COOKIE[self::COOKIE], 2)[0];
            self::model('AuthToken')->delete($selector);
            self::clearCookie();
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    // Dipanggil di public/index.php pada setiap request: login otomatis dari cookie "ingat perangkat".
    public static function restore()
    {
        if (self::check() || empty($_COOKIE[self::COOKIE])) return;

        $parts = explode(':', $_COOKIE[self::COOKIE], 2);
        if (count($parts) !== 2) return self::clearCookie();
        [$selector, $validator] = $parts;

        $tokens = self::model('AuthToken');
        $row = $tokens->find($selector);
        if (!$row) return self::clearCookie();

        if (!hash_equals($row['token_hash'], hash('sha256', $validator))) {
            // selector benar tapi validator salah => kemungkinan token dicuri: cabut semua token user ini
            $tokens->deleteForUser($row['user_id']);
            return self::clearCookie();
        }

        $user = self::model('User')->findById($row['user_id']);
        if (!$user) {
            $tokens->delete($selector);
            return self::clearCookie();
        }

        $tokens->delete($selector);             // token sekali pakai: diputar setiap dipakai
        self::login($user, true);
    }

    private static function issueRememberToken($userId)
    {
        $selector  = bin2hex(random_bytes(12));  // 24 karakter
        $validator = bin2hex(random_bytes(32));
        self::model('AuthToken')->create($userId, $selector, hash('sha256', $validator), REMEMBER_DAYS);
        setcookie(self::COOKIE, $selector . ':' . $validator, [
            'expires'  => time() + REMEMBER_DAYS * 86400,
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    private static function clearCookie()
    {
        setcookie(self::COOKIE, '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        unset($_COOKIE[self::COOKIE]);
    }

    private static function model($name)
    {
        require_once __DIR__ . "/../models/$name.php";
        return new $name;
    }
}
