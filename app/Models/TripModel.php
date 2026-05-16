<?php

namespace App\Models;

use App\Core\Database;

class TripModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getActiveTrips()
    {
        $this->db->query('SELECT 
            trips.*, 
            mountains.name as mountain_name
            FROM trips 
            JOIN mountains 
            ON trips.mountain_id = mountains.id 
            WHERE trips.status = "open" 
            ORDER BY trips.start_date ASC');

        return $this->db->resultSet();
    }

    public function getTripById($id)
    {
        $this->db->query('SELECT 
            trips.*, 
            mountains.name as mountain_name, 
            mountains.location 
            FROM trips 
            JOIN mountains 
            ON trips.mountain_id = mountains.id 
            WHERE trips.id = :id');

        $this->db->bind(':id', $id);

        return $this->db->single();
    }
    public function getTotalActiveTrips()
    {
        $this->db->query('SELECT COUNT(*) as total FROM trips WHERE status = "open"');
        $row = $this->db->single();
        return $row->total;
    }
}
