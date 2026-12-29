<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Skill
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM skills ORDER BY sort_order ASC, name ASC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
   
}
