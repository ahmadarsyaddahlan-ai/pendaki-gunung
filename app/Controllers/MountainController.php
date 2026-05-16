<?php

namespace App\Controllers;

use App\Core\Controller;

class MountainController extends Controller
{
    public function detail($id)
    {
        $mountainModel = $this->model('MountainModel');
        $reviewModel = $this->model('ReviewModel');
        
        $mountain = $mountainModel->getMountainById($id);
        $reviews = $reviewModel->getReviewsByMountain($id);

        if (!$mountain) {
            die('Gunung tidak ditemukan');
        }

        $data = [
            'title' => $mountain->name . ' - Detail Gunung',
            'mountain' => $mountain,
            'reviews' => $reviews
        ];

        $this->view('mountain/detail', $data);
    }

    public function store_review()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isLoggedIn()) redirect('auth/login');

            $data = [
                'user_id' => $_SESSION['user_id'],
                'mountain_id' => $_POST['mountain_id'],
                'rating' => $_POST['rating'],
                'comment' => $_POST['comment']
            ];

            $reviewModel = $this->model('ReviewModel');
            if ($reviewModel->addReview($data)) {
                flash('review_msg', 'Terima kasih atas ulasan Anda!');
                redirect('mountain/detail/' . $data['mountain_id']);
            }
        }
    }
}
