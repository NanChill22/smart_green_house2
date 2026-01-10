<?php

require_once __DIR__ . '/../models/User.php';


class AuthController
{
    private User $userModel;
    protected $db;
    
        public function __construct()
        {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            $this->userModel = new User();
        }

    /* ================= LOGIN ================= */
    public function login()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'dashboard');
            exit;
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }

        $email = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            $error = 'Email dan password wajib diisi.';
            require __DIR__ . '/../views/auth/login.php';
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {

            // Optional: cek email verification
            if (isset($user['email_verified_at']) && $user['email_verified_at'] === null) {
                $error = 'Email belum diverifikasi. Cek inbox email Anda.';
                require __DIR__ . '/../views/auth/login.php';
                return;
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            $_SESSION['user_role'] = $user['role'];

            header('Location: ' . BASE_URL . 'dashboard');
            exit;
        }

        $error = 'Email atau password salah.';
        require __DIR__ . '/../views/auth/login.php';
    }




    /* ================= VERIFY EMAIL ================= */
    public function verify()
    {
        $token = $_GET['token'] ?? '';

        if ($token && $this->userModel->verifyEmail($token)) {
            echo "Email berhasil diverifikasi. <a href='" . BASE_URL . "auth/login'>Login</a>";
            return;
        }

        echo "Token tidak valid atau sudah digunakan.";
    }

    /* ================= LOGOUT ================= */
    public function logout()
    {
        session_destroy();
        header('Location: ' . BASE_URL . 'auth/login');
        exit;
    }
}
