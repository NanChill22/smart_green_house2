<?php

class DashboardController
{
    private $sensorModel;
    private DeviceStatus $Device;
    public function __construct()
    {
        $this->checkAuth();
        $this->sensorModel = new Sensor();
        $this->Device = new DeviceStatus('smart_green_house');
    }

    private function checkAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }
    }

    private function fetchJson($url)
    {
        $json = @file_get_contents($url);
        return $json ? json_decode($json, true) : null;
    }

    /* ================= DASHBOARD ================= */

    public function index()
    {
        view('dashboard', [
            'latestSensorData' => $this->sensorModel->getLatestLog(),
            'latestDeviceStatus' => $this->sensorModel->getDeviceLog(),
            'historicalData' => $this->sensorModel->getHistoricalData(7),
            'title' => 'Dashboard'
        ]);
    }

    /* ================= KONTROL SENSOR ================= */

    public function kontrolSensor()
    {
        $controlStatus = $this->fetchJson(BASE_URL . 'sensor/getControlStatus');
        $kontrolLog = new KontrolLog();
        // new DeviceStatus('smart_green_house');

        view('kontrol_sensor', [
            'latestSensorData' => $this->sensorModel->getLatestLog(),
            'history' => $kontrolLog->findAll(10),
            'controlStatus' => $controlStatus,
            'preset' => $this->sensorModel->getAllPreset(),
            'preset_active' =>$this->Device->getTanamanActive(),
            'title' => 'Kontrol Sensor & Aktuator'
        ]);
    }

    public function tambahTanaman()
    {
        view('tambah_tanaman', [
            'title' => 'tambah tanaman'
        ]);
    }
    public function hapusTanaman()
    {
        view('hapus_tanaman', [
            'title' => 'hapus_tanaman'
        ]);
    }

    /* ================= PROFILE ================= */

    public function profile()
    {
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);

        if (!$user) {
            die('User tidak ditemukan');
        }

        view('profile', [
            'user' => $user,
            'title' => 'Profil Saya'
        ]);
    }

    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $userModel = new User();
        $userId = $_SESSION['user_id'];

        $nama = trim($_POST['nama'] ?? '');
        $password = $_POST['password'] ?? '';
        $konfirmasi = $_POST['konfirmasi_password'] ?? '';

        $errors = [];

        if ($nama === '') {
            $errors[] = 'Nama tidak boleh kosong';
        }

        if ($password !== '') {
            if (strlen($password) < 8) {
                $errors[] = 'Password minimal 8 karakter';
            }
            if ($password !== $konfirmasi) {
                $errors[] = 'Konfirmasi password tidak cocok';
            }
        }

        if ($errors) {
            view('profile', [
                'user' => $userModel->findById($userId),
                'errors' => $errors,
                'title' => 'Profil Saya'
            ]);
            return;
        }

        $userModel->updateName($userId, $nama);
        $_SESSION['user_nama'] = $nama;

        if ($password !== '') {
            $userModel->updatePassword($userId, $password);
        }

        header('Location: ' . BASE_URL . 'dashboard/profile?success=1');
        exit;
    }

    /* ================= HAPUS AKUN ================= */

    public function hapusAkun()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'dashboard/profile');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $password = $_POST['password'] ?? '';

        // if ($password === '') {
        //     header('Location: ' . BASE_URL . 'dashboard/profile?error=Password wajib diisi');
        //     exit;
        // }

        $userModel = new User();
        $user = $userModel->getUserWithPassword($userId);

        if (!$user || !password_verify($password, $user['password'])) {
            header('Location: ' . BASE_URL . 'dashboard/profile?error=Password salah');
            exit;
        }

        $userModel->delete($userId);
        session_destroy();

        header('Location: ' . BASE_URL . 'auth/login?deleted=1');
        exit;
    }
}
