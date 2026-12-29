<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class SocialLink
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getVisible(): array
    {
        $sql = "
            SELECT *
            FROM social_links
            WHERE is_visible = 1
            ORDER BY sort_order ASC
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
