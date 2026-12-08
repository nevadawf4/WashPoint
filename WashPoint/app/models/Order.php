<?php
class Order
{
    public const STATUS = ['menunggu', 'diproses', 'selesai', 'dibatalkan'];

    public function create($userId, $serviceId, $berat, $total, $alamat, $catatan)
    {
        Database::query(
            'INSERT INTO orders (user_id, service_id, berat, total, alamat, catatan) VALUES (?,?,?,?,?,?)',
            [$userId, $serviceId, $berat, $total, $alamat, $catatan]
        );
    }

    public function byUser($userId)
    {
        return Database::query(
            'SELECT o.*, s.nama AS layanan FROM orders o JOIN services s ON s.id = o.service_id
             WHERE o.user_id = ? ORDER BY o.id DESC', [$userId]
        )->fetchAll();
    }

    public function all()
    {
        return Database::query(
            'SELECT o.*, s.nama AS layanan, u.nama AS pelanggan FROM orders o
             JOIN services s ON s.id = o.service_id JOIN users u ON u.id = o.user_id
             ORDER BY o.id DESC'
        )->fetchAll();
    }

    public function updateStatus($id, $status)
    {
        if (in_array($status, self::STATUS, true)) {
            Database::query('UPDATE orders SET status = ? WHERE id = ?', [$status, $id]);
        }
    }
}
