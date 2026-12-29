<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Experience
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
            FROM experiences
            ORDER BY is_current DESC, start_date DESC, sort_order ASC
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
