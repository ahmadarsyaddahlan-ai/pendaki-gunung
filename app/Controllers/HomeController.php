<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $mountainModel = $this->model('MountainModel');
        $tripModel = $this->model('TripModel');

        $keyword = isset($_GET['search']) ? $_GET['search'] : '';
        $difficulty = isset($_GET['difficulty']) ? $_GET['difficulty'] : '';
        
        if (!empty($keyword)) {
            $mountains = $mountainModel->searchMountains($keyword);
        } elseif (!empty($difficulty)) {
            $mountains = $mountainModel->getMountainsByDifficulty($difficulty);
        } else {
            $mountains = $mountainModel->getAllMountains();
        }

        $trips = $tripModel->getActiveTrips();
        if (!empty($keyword)) {
            $trips = array_filter($trips, function($t) use ($keyword) {
                return stripos($t->mountain_name, $keyword) !== false || stripos($t->title, $keyword) !== false;
            });
        }

        // Add average rating to each mountain
        foreach($mountains as &$mountain) {
            $mountain->avg_rating = $mountainModel->getAverageRating($mountain->id);
        }

        $data = [
            'title' => 'Pendaki Gunung Nusantara - Jelajahi Keindahan Puncak Indonesia',
            'mountains' => $mountains,
            'trips' => $trips
        ];
        
        $this->view('landing/index', $data);
    }
}
