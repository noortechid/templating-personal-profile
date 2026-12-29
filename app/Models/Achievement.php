<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Achievement
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll(): array
    {
        $sql = "
            SELECT *
            FROM achievements
            ORDER BY achieved_at DESC, sort_order ASC
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
