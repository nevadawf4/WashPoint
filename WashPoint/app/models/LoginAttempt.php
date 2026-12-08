<?php
// Pencatatan login gagal per (identifier + IP) untuk membatasi percobaan
class LoginAttempt
{
    public function record($identifier, $ip)
    {
        Database::query('INSERT INTO login_attempts (identifier, ip) VALUES (?, ?)', [$identifier, $ip]);
    }

    public function recentFailures($identifier, $ip, $minutes)
    {
        return (int)Database::query(
            'SELECT COUNT(*) FROM login_attempts
             WHERE identifier = ? AND ip = ? AND created_at > DATE_SUB(NOW(), INTERVAL ' . (int)$minutes . ' MINUTE)',
            [$identifier, $ip]
        )->fetchColumn();
    }

    public function clear($identifier, $ip)
    {
        Database::query('DELETE FROM login_attempts WHERE identifier = ? AND ip = ?', [$identifier, $ip]);
    }
}
