<?php

namespace App\Controllers;

use App\Core\Controller;

class AdminController extends Controller
{
    private $db;

    public function __construct()
    {
        if (!isLoggedIn() || $_SESSION['user_role'] != 'admin') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $bookingModel = $this->model('BookingModel');
        $userModel = $this->model('UserModel');
        $mountainModel = $this->model('MountainModel');
        $tripModel = $this->model('TripModel');

        $bookings = $bookingModel->getAllBookings();

        $data = [
            'title' => 'Admin Panel - Pendaki Gunung Nusantara',
            'admin_name' => $_SESSION['user_name'],
            'stats' => [
                'users' => $userModel->getTotalUsers(),
                'trips' => $tripModel->getTotalActiveTrips(),
                'mountains' => $mountainModel->getTotalMountains(),
                'pending_payments' => count(array_filter($bookings, function($b) { return $b->status == 'pending'; }))
            ],
            'bookings' => $bookings
        ];
        
        $this->view('admin/dashboard', $data);
    }

    public function verify($id)
    {
        $bookingModel = $this->model('BookingModel');
        if ($bookingModel->updateStatus($id, 'confirmed')) {
            flash('admin_msg', 'Pemesanan berhasil diverifikasi');
            redirect('admin/index');
        }
    }

    public function reject($id)
    {
        $bookingModel = $this->model('BookingModel');
        if ($bookingModel->updateStatus($id, 'cancelled')) {
            flash('admin_msg', 'Pemesanan telah ditolak');
            redirect('admin/index');
        }
    }

    // Mountain Management
    public function mountains()
    {
        $mountainModel = $this->model('MountainModel');
        $mountains = $mountainModel->getAllMountains();
        
        $data = [
            'title' => 'Kelola Gunung - Admin Panel',
            'admin_name' => $_SESSION['user_name'],
            'mountains' => $mountains
        ];

        $this->view('admin/mountains/index', $data);
    }

    public function add_mountain()
    {
        $data = [
            'title' => 'Tambah Gunung Baru - Admin Panel',
            'admin_name' => $_SESSION['user_name']
        ];

        $this->view('admin/mountains/add', $data);
    }

    public function store_mountain()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $height = intval($_POST['height'] ?? 0);
            $difficulty = trim($_POST['difficulty'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            $image_url = null; // default: no image
            
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
                // Path fisik folder upload - harus di dalam /public/ agar bisa diakses browser
                $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/public/uploads/mountains/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_extension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
                $file_name = time() . '_' . uniqid() . '.' . $file_extension;
                $target_file = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
                    // URL untuk ditampilkan di browser
                    $image_url = URLROOT . '/uploads/mountains/' . $file_name;
                }
            }

            $this->db = new \App\Core\Database();
            $this->db->query('INSERT INTO mountains (name, location, height_mdpl, difficulty_level, description, image_url) VALUES (:name, :location, :height, :difficulty, :description, :image_url)');
            $this->db->bind(':name', $name);
            $this->db->bind(':location', $location);
            $this->db->bind(':height', $height);
            $this->db->bind(':difficulty', $difficulty);
            $this->db->bind(':description', $description);
            $this->db->bind(':image_url', $image_url);

            if ($this->db->execute()) {
                flash('admin_msg', 'Gunung baru berhasil ditambahkan!');
                redirect('admin/mountains');
            }
        }
    }

    public function edit_mountain($id)
    {
        $mountainModel = $this->model('MountainModel');
        $mountain = $mountainModel->getMountainById($id);

        if (!$mountain) {
            flash('admin_msg', 'Gunung tidak ditemukan');
            redirect('admin/mountains');
        }

        $data = [
            'title' => 'Edit Gunung - Admin Panel',
            'admin_name' => $_SESSION['user_name'],
            'mountain' => $mountain
        ];

        $this->view('admin/mountains/edit', $data);
    }

    public function update_mountain($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $height = intval($_POST['height'] ?? 0);
            $difficulty = trim($_POST['difficulty'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            $this->db = new \App\Core\Database();
            
            // Check if there's a new image upload
            $image_url = null;
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
                $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/public/uploads/mountains/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_extension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
                $file_name = time() . '_' . uniqid() . '.' . $file_extension;
                $target_file = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
                    $image_url = URLROOT . '/uploads/mountains/' . $file_name;
                }
            }

            // Jika ada image baru, update termasuk image_url; jika tidak, biarkan image_url lama
            if ($image_url) {
                $this->db->query('UPDATE mountains SET name = :name, location = :location, height_mdpl = :height, difficulty_level = :difficulty, description = :description, image_url = :image_url WHERE id = :id');
                $this->db->bind(':image_url', $image_url);
            } else {
                $this->db->query('UPDATE mountains SET name = :name, location = :location, height_mdpl = :height, difficulty_level = :difficulty, description = :description WHERE id = :id');
            }

            $this->db->bind(':name', $name);
            $this->db->bind(':location', $location);
            $this->db->bind(':height', $height);
            $this->db->bind(':difficulty', $difficulty);
            $this->db->bind(':description', $description);
            $this->db->bind(':id', $id);

            if ($this->db->execute()) {
                flash('admin_msg', 'Data gunung berhasil diperbarui!');
                redirect('admin/mountains');
            } else {
                flash('admin_msg', 'Gagal memperbarui data gunung.');
                redirect('admin/mountains');
            }
        }
    }

    public function delete_mountain($id)
    {
        $this->db = new \App\Core\Database();
        
        try {
            // Hapus data terkait terlebih dahulu (cascade delete manual)
            // 1. Dapatkan semua trip untuk gunung ini
            $this->db->query('SELECT id FROM trips WHERE mountain_id = :id');
            $this->db->bind(':id', $id);
            $trips = $this->db->resultSet();

            foreach ($trips as $trip) {
                // 2. Dapatkan semua booking untuk trip ini
                $this->db->query('SELECT id FROM bookings WHERE trip_id = :trip_id');
                $this->db->bind(':trip_id', $trip->id);
                $bookings = $this->db->resultSet();

                foreach ($bookings as $booking) {
                    // 3. Hapus payment untuk booking ini
                    $this->db->query('DELETE FROM payments WHERE booking_id = :booking_id');
                    $this->db->bind(':booking_id', $booking->id);
                    $this->db->execute();

                    // 4. Hapus booking
                    $this->db->query('DELETE FROM bookings WHERE id = :booking_id');
                    $this->db->bind(':booking_id', $booking->id);
                    $this->db->execute();
                }

                // 5. Hapus trip
                $this->db->query('DELETE FROM trips WHERE id = :trip_id');
                $this->db->bind(':trip_id', $trip->id);
                $this->db->execute();
            }

            // 6. Hapus ulasan
            $this->db->query('DELETE FROM reviews WHERE mountain_id = :id');
            $this->db->bind(':id', $id);
            $this->db->execute();

            // 7. Hapus gunung
            $this->db->query('DELETE FROM mountains WHERE id = :id');
            $this->db->bind(':id', $id);
            
            if ($this->db->execute()) {
                flash('admin_msg', 'Gunung beserta seluruh data terkait berhasil dihapus!');
            } else {
                flash('admin_msg', 'Gagal menghapus gunung.');
            }
        } catch (\PDOException $e) {
            flash('admin_msg', 'Terjadi kesalahan sistem saat menghapus gunung.');
        }
        
        redirect('admin/mountains');
    }

    // Trip Management
    public function trips()
    {
        $tripModel = $this->model('TripModel');
        $trips = $tripModel->getActiveTrips();
        
        $data = [
            'title' => 'Kelola Trip - Admin Panel',
            'admin_name' => $_SESSION['user_name'],
            'trips' => $trips
        ];

        $this->view('admin/trips/index', $data);
    }

    public function add_trip()
    {
        $mountainModel = $this->model('MountainModel');
        $mountains = $mountainModel->getAllMountains();

        $data = [
            'title' => 'Buat Trip Baru - Admin Panel',
            'admin_name' => $_SESSION['user_name'],
            'mountains' => $mountains
        ];

        $this->view('admin/trips/add', $data);
    }

    public function store_trip()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $mountain_id = intval($_POST['mountain_id'] ?? 0);
            $title       = trim($_POST['title'] ?? '');
            $start_date  = trim($_POST['start_date'] ?? '');
            $end_date    = trim($_POST['end_date'] ?? '');
            $price       = floatval($_POST['price'] ?? 0);
            $quota       = intval($_POST['quota'] ?? 0);

            $this->db = new \App\Core\Database();
            $this->db->query('INSERT INTO trips (mountain_id, title, start_date, end_date, price, quota, remaining_quota) VALUES (:mountain_id, :title, :start_date, :end_date, :price, :quota, :remaining_quota)');
            $this->db->bind(':mountain_id', $mountain_id);
            $this->db->bind(':title', $title);
            $this->db->bind(':start_date', $start_date);
            $this->db->bind(':end_date', $end_date);
            $this->db->bind(':price', $price);
            $this->db->bind(':quota', $quota);
            $this->db->bind(':remaining_quota', $quota);

            if ($this->db->execute()) {
                flash('admin_msg', 'Paket trip berhasil dibuat!');
                redirect('admin/trips');
            }
        }
    }

    public function users()
    {
        $this->db = new \App\Core\Database();
        $this->db->query('SELECT * FROM users ORDER BY created_at DESC');
        $users = $this->db->resultSet();

        $data = [
            'title' => 'Manajemen Pengguna - Admin Panel',
            'admin_name' => $_SESSION['user_name'],
            'users' => $users
        ];

        $this->view('admin/users/index', $data);
    }

    public function verifications()
    {
        $bookingModel = $this->model('BookingModel');
        $bookings = $bookingModel->getAllBookings();

        $data = [
            'title' => 'Verifikasi Pembayaran - Admin Panel',
            'admin_name' => $_SESSION['user_name'],
            'bookings' => $bookings
        ];

        $this->view('admin/verifications/index', $data);
    }

    public function finance()
    {
        $bookingModel = $this->model('BookingModel');
        $bookings = $bookingModel->getAllBookings();
        $stats = $bookingModel->getFinancialStats();

        $data = [
            'title' => 'Laporan Keuangan - Admin Panel',
            'admin_name' => $_SESSION['user_name'],
            'bookings' => $bookings,
            'stats' => $stats
        ];

        $this->view('admin/finance/index', $data);
    }
}
