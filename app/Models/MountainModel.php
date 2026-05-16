<?php

namespace App\Models;

use App\Core\Database;

class MountainModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAllMountains()
    {
        $this->db->query('SELECT * FROM mountains ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    public function getMountainById($id)
    {
        $this->db->query('SELECT * FROM mountains WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getAverageRating($mountain_id)
    {
        $this->db->query('SELECT AVG(rating) as avg_rating FROM reviews WHERE mountain_id = :mountain_id');
        $this->db->bind(':mountain_id', $mountain_id);
        $row = $this->db->single();
        return $row->avg_rating ? round($row->avg_rating, 1) : 0;
    }

    public function searchMountains($keyword)
    {
        $this->db->query('SELECT * FROM mountains WHERE name LIKE :keyword OR location LIKE :keyword');
        $this->db->bind(':keyword', '%' . $keyword . '%');
        return $this->db->resultSet();
    }

    public function getMountainsByDifficulty($difficulty)
    {
        $this->db->query('SELECT * FROM mountains WHERE difficulty_level = :difficulty');
        $this->db->bind(':difficulty', $difficulty);
        return $this->db->resultSet();
    }
    public function getTotalMountains()
    {
        $this->db->query('SELECT COUNT(*) as total FROM mountains');
        $row = $this->db->single();
        return $row->total;
    }
}
