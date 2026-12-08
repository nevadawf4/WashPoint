<?php
class Service
{
    public function all()
    {
        return Database::query('SELECT * FROM services ORDER BY id')->fetchAll();
    }

    public function find($id)
    {
        return Database::query('SELECT * FROM services WHERE id = ?', [$id])->fetch();
    }
}
