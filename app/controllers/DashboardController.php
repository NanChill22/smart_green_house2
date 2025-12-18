<?php

class DashboardController
{
    private $sensorModel;
    private $laporanHarianModel;

    public function __construct()
    {
        $this->checkAuth();

        $this->sensorModel = new Sensor();
        $this->laporanHarianModel = new LaporanHarian();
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
        // Generate laporan harian sekali di dashboard
        $this->laporanHarianModel->generateTodayReport();

        $data = [
            'latestSensorData' => $this->sensorModel->getLatestLog(),
            'latestDeviceStatus' => $this->sensorModel->getDeviceLog(),
            'historicalData' => $this->sensorModel->getHistoricalData(7),
            // 'dailyReports' => $this->laporanHarianModel->findAll(),
            'title' => 'Dashboard'
        ];

        view('dashboard', $data);
    }

    /* ================= LAPORAN ================= */

    public function laporanHarian()
    {
        view('laporan_harian', [
            'reports' => $this->laporanHarianModel->findAll('DESC'),
            'title' => 'Laporan Harian'
        ]);
    }

    /* ================= KONTROL SENSOR ================= */

    public function kontrolSensor()
    {
        $controlStatus = $this->fetchJson(BASE_URL . 'sensor/getControlStatus');

        $kontrolLog = new KontrolLog();

        view('kontrol_sensor', [
            'latestSensorData' => $this->sensorModel->getLatestLog(),
            'history' => $kontrolLog->findAll(10),
            'controlStatus' => $controlStatus,
            'title' => 'Kontrol Sensor & Aktuator'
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
            'title' => 'Ubah Profil'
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
                'title' => 'Ubah Profil'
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

    /* ================= EXPORT ================= */

    public function exportCsv()
    {
        $reports = $this->laporanHarianModel->findAll('ASC');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename=laporan_' . date('Y-m-d') . '.csv');

        $out = fopen('php://output', 'w');

        fputcsv($out, [
            'Tanggal', 'Suhu Rata', 'Kelembaban Rata',
            'Pompa (menit)', 'Kipas (menit)', 'Tanaman'
        ]);

        foreach ($reports as $r) {
            fputcsv($out, [
                $r['tanggal'],
                $r['suhu_rata'],
                $r['kelembaban_rata'],
                $r['pompa_durasi'],
                $r['kipas_durasi'],
                $r['jenis_tanaman']
            ]);
        }

        fclose($out);
        exit;
    }
}
