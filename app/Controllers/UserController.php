<?php

namespace App\Controllers;

use App\Core\Controller;

class UserController extends Controller
{
    public function __construct()
    {
        if (!isLoggedIn()) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $bookingModel = $this->model('BookingModel');
        $bookings = $bookingModel->getBookingsByUserId($_SESSION['user_id']);
        $stats = $bookingModel->getUserStats($_SESSION['user_id']);

        $data = [
            'title' => 'Dashboard User - Pendaki Gunung Nusantara',
            'user' => [
                'name' => $_SESSION['user_name'],
                'role' => strtoupper($_SESSION['user_role']),
                'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['user_name']) . '&background=adceb9&color=28332c'
            ],
            'bookings' => $bookings,
            'stats' => $stats
        ];
        
        $this->view('user/dashboard', $data);
    }
}
