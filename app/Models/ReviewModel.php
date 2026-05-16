<?php

namespace App\Models;

use App\Core\Database;

class ReviewModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getReviewsByMountain($mountain_id)
    {
        $this->db->query('SELECT reviews.*, users.name as user_name 
                          FROM reviews 
                          JOIN users ON reviews.user_id = users.id 
                          WHERE reviews.mountain_id = :mountain_id 
                          ORDER BY reviews.id DESC');
        $this->db->bind(':mountain_id', $mountain_id);
        return $this->db->resultSet();
    }

    public function addReview($data)
    {
        $this->db->query('INSERT INTO reviews (user_id, mountain_id, rating, comment) VALUES (:user_id, :mountain_id, :rating, :comment)');
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':mountain_id', $data['mountain_id']);
        $this->db->bind(':rating', $data['rating']);
        $this->db->bind(':comment', $data['comment']);
        return $this->db->execute();
    }
}
