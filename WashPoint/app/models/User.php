<?php
class User
{
    public function findById($id)
    {
        return Database::query('SELECT * FROM users WHERE id = ?', [$id])->fetch();
    }

    public function findByEmail($email)
    {
        return Database::query('SELECT * FROM users WHERE email = ?', [strtolower($email)])->fetch();
    }

    public function findByPhone($phone)
    {
        return Database::query('SELECT * FROM users WHERE phone = ?', [$phone])->fetch();
    }

    // Login: identifier bisa email atau nomor HP (format apa pun yang dikenali normalize_phone)
    public function findByIdentifier($identifier)
    {
        if (strpos($identifier, '@') !== false) {
            return $this->findByEmail($identifier);
        }
        $phone = normalize_phone($identifier);
        return $phone ? $this->findByPhone($phone) : false;
    }

    // Pendaftaran publik SELALU membuat role 'pelanggan'. Admin dibuat lewat seed/DB, bukan form.
    public function create($nama, $phone, $email, $password)
    {
        Database::query(
            "INSERT INTO users (nama, email, phone, password, role, terms_accepted_at)
             VALUES (?, ?, ?, ?, 'pelanggan', NOW())",
            [$nama, strtolower($email), $phone, password_hash($password, PASSWORD_DEFAULT)]
        );
    }

    public function updatePasswordHash($id, $hash)
    {
        Database::query('UPDATE users SET password = ? WHERE id = ?', [$hash, $id]);
    }
}
