<?php

namespace App\Controllers;

use App\Core\Controller;

class BookingController extends Controller
{
    private $db;

    public function __construct()
    {
        if (!isLoggedIn()) {
            flash('login_error', 'Silakan login terlebih dahulu untuk melakukan booking', 'alert alert-warning');
            redirect('auth/login');
        }
    }

    public function create($id)
    {
        $tripModel = $this->model('TripModel');
        $trip = $tripModel->getTripById($id);

        if (!$trip) {
            die('Trip tidak ditemukan');
        }

        $data = [
            'title' => 'Konfirmasi Booking - ' . $trip->title,
            'trip' => $trip
        ];

        $this->view('booking/confirm', $data);
    }

  public function store()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $trip_id = (int) $_POST['trip_id'];

        $user_id = $_SESSION['user_id'];

        // Ambil data trip dari database
        $tripModel = $this->model('TripModel');
        $trip = $tripModel->getTripById($trip_id);

        // Validasi trip
        if (!$trip) {
            die('Trip tidak ditemukan');
        }

        // Gunakan harga dari database
        $total_amount = $trip->price;

        // Validasi kuota
        if ($trip->remaining_quota <= 0) {
            die('Kuota trip sudah habis');
        }

        // Generate booking code aman
        $booking_code = 'PGN-' . strtoupper(bin2hex(random_bytes(3)));

        $this->db = new \App\Core\Database();

        // Simpan booking
        $this->db->query('INSERT INTO bookings 
            (user_id, trip_id, booking_code, total_amount, status) 
            VALUES 
            (:user_id, :trip_id, :booking_code, :total_amount, :status)');

        $this->db->bind(':user_id', $user_id);
        $this->db->bind(':trip_id', $trip_id);
        $this->db->bind(':booking_code', $booking_code);
        $this->db->bind(':total_amount', $total_amount);
        $this->db->bind(':status', 'pending');

        if ($this->db->execute()) {

            // Ambil ID booking
            $booking_id = $this->db->lastInsertId();

            // Simpan payment
            $this->db->query('INSERT INTO payments 
                (booking_id, amount, status) 
                VALUES 
                (:booking_id, :amount, :status)');

            $this->db->bind(':booking_id', $booking_id);
            $this->db->bind(':amount', $total_amount);
            $this->db->bind(':status', 'pending');

            $this->db->execute();

            // Kurangi kuota trip
            $this->db->query('UPDATE trips 
                SET remaining_quota = remaining_quota - 1 
                WHERE id = :trip_id');

            $this->db->bind(':trip_id', $trip_id);

            $this->db->execute();

            flash(
                'booking_success',
                'Booking berhasil! Silakan unggah bukti pembayaran.'
            );

            redirect('user/index');

        } else {

            die('Gagal melakukan booking');

        }
    }
}
    public function uploadProof()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (!isset($_FILES['proof'])) {
            die('File tidak ditemukan');
        }

        $booking_id = (int) $_POST['booking_id'];

        $file = $_FILES['proof'];

        // Cek error upload
        if ($file['error'] !== 0) {
            die('Terjadi kesalahan upload');
        }

        // Validasi ukuran file (max 2MB)
        if ($file['size'] > 2 * 1024 * 1024) {
            die('Ukuran file terlalu besar. Maksimal 2MB');
        }

        // Validasi extension
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowedExtensions)) {
            die('Format file tidak diizinkan');
        }

        // Validasi mime type
        $allowedMimeTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowedMimeTypes)) {
            die('File tidak valid');
        }

        // Generate nama random aman
        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

        // Folder upload
        $targetDir = '../public/uploads/payment_proofs/';

        // Buat folder jika belum ada
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $targetFile = $targetDir . $fileName;

        // Upload file
        if (move_uploaded_file($file['tmp_name'], $targetFile)) {

            $this->db = new \App\Core\Database();

            $this->db->query('UPDATE payments 
                              SET proof_url = :proof_url 
                              WHERE booking_id = :booking_id');

            $this->db->bind(':proof_url', $fileName);
            $this->db->bind(':booking_id', $booking_id);

            if ($this->db->execute()) {

                flash(
                    'upload_success',
                    'Bukti pembayaran berhasil diunggah! Menunggu verifikasi admin.'
                );

                redirect('user/index');

            } else {

                die('Gagal menyimpan data pembayaran');

            }

        } else {

            die('Gagal upload file');

        }
    }
}

    public function ticket($id)
    {
        $bookingModel = $this->model('BookingModel');
        $booking = $bookingModel->getBookingById($id);

        // Security: Ensure user can only view their own ticket unless admin
        if ($_SESSION['user_role'] != 'admin' && $booking->user_id != $_SESSION['user_id']) {
            redirect('user/index');
        }

        if ($booking->status != 'confirmed') {
            die('Tiket hanya tersedia untuk pesanan yang sudah lunas/diverifikasi.');
        }

        $data = [
            'title' => 'Tiket Ekspedisi - ' . $booking->booking_code,
            'booking' => $booking
        ];

        $this->view('booking/ticket', $data);
    }
}
