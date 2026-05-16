<?php

namespace App\Controllers;

use App\Core\Controller;

class TripController extends Controller
{
    public function detail($id)
    {
        $tripModel = $this->model('TripModel');
        $trip = $tripModel->getTripById($id);

        if (!$trip) {
            die('Trip tidak ditemukan');
        }

        $data = [
            'title' => $trip->title . ' - Detail Perjalanan',
            'trip' => $trip
        ];

        $this->view('trip/detail', $data);
    }
}
