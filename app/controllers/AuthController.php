<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->userModel = new User();
    }

    /**
     * Show login page
     */
    public function login()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'dashboard');
            exit;
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Handle login
     */
    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }

        $email    = $_POST['username'] ?? ''; // INPUT LOGIN PAKAI EMAIL
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Email dan password wajib diisi.';
            require __DIR__ . '/../views/auth/login.php';
            return;
        }

        // 🔥 PANGGIL METHOD YANG BENAR
        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            $_SESSION['user_role'] = $user['role'];

            header('Location: ' . BASE_URL . 'dashboard');
            exit;
        }

        $error = 'Email atau password salah.';
        require __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Logout
     */
    public function logout()
    {
        session_destroy();
        header('Location: ' . BASE_URL . 'auth/login');
        exit;
    }

    /**
     * Show register page
     */
    public function register()
    {
        require_once __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Handle register
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'auth/register');
            exit;
        }

        $nama      = $_POST['nama'] ?? '';
        $email     = $_POST['email'] ?? '';
        $password  = $_POST['password'] ?? '';
        $konfirmasi= $_POST['konfirmasi_password'] ?? '';
        $role      = 'petani'; // SESUAI ENUM DB

        $errors = [];

        if (!$nama || !$email || !$password || !$konfirmasi) {
            $errors[] = 'Semua field wajib diisi.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Password minimal 8 karakter.';
        }

        if ($password !== $konfirmasi) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }

        if ($this->userModel->findByEmail($email)) {
            $errors[] = 'Email sudah terdaftar.';
        }

        if ($errors) {
            require __DIR__ . '/../views/auth/register.php';
            return;
        }

        $this->userModel->create($nama, $email, $password, $role);

        header('Location: ' . BASE_URL . 'auth/login?status=registered');
        exit;
    }
}
