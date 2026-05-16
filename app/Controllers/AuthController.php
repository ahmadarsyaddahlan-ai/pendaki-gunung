<?php

namespace App\Controllers;

use App\Core\Controller;

class AuthController extends Controller
{
    public function login()
    {
        if (isLoggedIn()) {
            if ($_SESSION['user_role'] == 'admin') {
                redirect('admin/index');
            } else {
                redirect('user/index');
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            // Sanitize POST data
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            // Init model
            $userModel = $this->model('UserModel');
            
            // Check for user
            $loggedInUser = $userModel->login($email, $password);

            if ($loggedInUser) {
                // Create Session
                $this->createUserSession($loggedInUser);
            } else {
                flash('login_error', 'Email atau password salah', 'alert alert-danger');
                $this->view('auth/login', ['title' => 'Masuk - Pendaki Gunung Nusantara']);
            }
        } else {
            // Init data
            $data = [
                'title' => 'Masuk - Pendaki Gunung Nusantara'
            ];
            
            // Load view
            $this->view('auth/login', $data);
        }
    }

    public function createUserSession($user)
{
    // Regenerate session untuk mencegah session fixation
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user->id;
    $_SESSION['user_email'] = $user->email;
    $_SESSION['user_name'] = $user->name;
    $_SESSION['user_role'] = $user->role;

    if ($user->role == 'admin') {
        redirect('admin/index');
    } else {
        redirect('user/index');
    }
}

    public function logout()
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_role']);
        session_destroy();
        redirect('auth/login');
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
            ];

            $userModel = $this->model('UserModel');

            // Cek apakah email sudah terdaftar
            if ($userModel->findUserByEmail($data['email'])) {
                flash('register_error', 'Email sudah terdaftar, silakan gunakan email lain.', 'text-red-500 bg-red-100/10 p-3 rounded-lg text-sm text-center border border-red-500/20');
                redirect('auth/register');
                return;
            }

            // Hash password
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

            // Register user
            if ($userModel->register($data)) {
                flash('register_success', 'Pendaftaran berhasil! Silakan login.', 'text-green-500 bg-green-100/10 p-3 rounded-lg text-sm text-center border border-green-500/20');
                redirect('auth/login');
            } else {
                flash('register_error', 'Terjadi kesalahan sistem.', 'text-red-500 bg-red-100/10 p-3 rounded-lg text-sm text-center border border-red-500/20');
                redirect('auth/register');
            }
        } else {
            $data = [
                'title' => 'Daftar - Pendaki Gunung Nusantara'
            ];
            
            $this->view('auth/register', $data);
        }
    }
}
