<?php

namespace App\Models;

use App\Core\Database;

class BookingModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getBookingsByUserId($user_id)
    {
        $this->db->query('SELECT bookings.*, trips.title as trip_title, trips.start_date, mountains.name as mountain_name 
                          FROM bookings 
                          JOIN trips ON bookings.trip_id = trips.id 
                          JOIN mountains ON trips.mountain_id = mountains.id 
                          WHERE bookings.user_id = :user_id 
                          ORDER BY bookings.created_at DESC');
        $this->db->bind(':user_id', $user_id);
        return $this->db->resultSet();
    }

    public function getAllBookings()
    {
        $this->db->query('SELECT bookings.*, trips.title as trip_title, users.name as user_name, payments.proof_url 
                          FROM bookings 
                          JOIN trips ON bookings.trip_id = trips.id 
                          JOIN users ON bookings.user_id = users.id 
                          LEFT JOIN payments ON bookings.id = payments.booking_id
                          ORDER BY bookings.created_at DESC');
        return $this->db->resultSet();
    }

    public function updateStatus($id, $status)
    {
        $this->db->query('UPDATE bookings SET status = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }

    public function getUserStats($userId) {
        $this->db->query("SELECT 
            COUNT(CASE WHEN status = 'confirmed' THEN 1 END) as total_summits,
            COUNT(CASE WHEN status = 'pending' THEN 1 END) as upcoming_trips
            FROM bookings WHERE user_id = :user_id");
        $this->db->bind(':user_id', $userId);
        return $this->db->single();
    }

    public function getFinancialStats() {
        $this->db->query("SELECT 
            COALESCE(SUM(CASE WHEN status = 'confirmed' THEN total_amount ELSE 0 END), 0) as total_revenue,
            COALESCE(SUM(CASE WHEN status = 'pending' THEN total_amount ELSE 0 END), 0) as pending_revenue,
            COUNT(CASE WHEN status = 'confirmed' THEN 1 END) as successful_transactions,
            COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_payments
            FROM bookings");
        return $this->db->single();
    }

    public function getBookingById($id)
    {
        $this->db->query('SELECT bookings.*, trips.title as trip_title, trips.start_date, users.name as user_name, mountains.name as mountain_name 
                          FROM bookings 
                          JOIN trips ON bookings.trip_id = trips.id 
                          JOIN users ON bookings.user_id = users.id 
                          JOIN mountains ON trips.mountain_id = mountains.id 
                          WHERE bookings.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
}
