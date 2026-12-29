<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Project
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getPublished(): array
    {
        $sql = "
            SELECT
                p.*,
                GROUP_CONCAT(
                    DISTINCT s.name
                    ORDER BY s.name
                    SEPARATOR ','
                ) AS skills
            FROM projects p
            LEFT JOIN project_skills ps
                ON ps.project_id = p.id
            LEFT JOIN skills s
                ON s.id = ps.skill_id
            WHERE p.status = 'published'
            GROUP BY p.id
            ORDER BY p.is_featured DESC, p.sort_order ASC, p.created_at DESC
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
