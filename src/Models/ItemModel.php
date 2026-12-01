<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

final class ItemModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /** @return list<array{id: int|string, nom: string, description: string}> */
    public function findAll(): array
    {
        $statement = $this->db->query('SELECT id, nom, description FROM items');

        return $statement->fetchAll();
    }
}
