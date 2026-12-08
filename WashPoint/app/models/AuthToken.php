<?php
// Token "Ingat perangkat ini"
class AuthToken
{
    public function create($userId, $selector, $tokenHash, $days)
    {
        Database::query(
            'INSERT INTO remember_tokens (user_id, selector, token_hash, expires_at)
             VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL ' . (int)$days . ' DAY))',
            [$userId, $selector, $tokenHash]
        );
    }

    // Hanya token yang belum kedaluwarsa
    public function find($selector)
    {
        return Database::query(
            'SELECT * FROM remember_tokens WHERE selector = ? AND expires_at > NOW()', [$selector]
        )->fetch();
    }

    public function delete($selector)
    {
        Database::query('DELETE FROM remember_tokens WHERE selector = ?', [$selector]);
    }

    public function deleteForUser($userId)
    {
        Database::query('DELETE FROM remember_tokens WHERE user_id = ?', [$userId]);
    }
}
