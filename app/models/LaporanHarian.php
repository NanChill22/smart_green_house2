<?php

class LaporanHarian
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getDbConnection();
    }

    /**
     * Create atau Update laporan harian
     *
     * @param string $tanggal
     * @param string $jenisTanaman
     * @param float  $suhuRata
     * @param float  $kelembabanRata
     * @param int    $pompaDurasi
     * @param int    $kipasDurasi
     * @return bool
     */
    public function createOrUpdate(
        $tanggal,
        $jenisTanaman,
        $suhuRata,
        $kelembapanRata,
        $kelembapanTanahRata,
        $pompaDurasi,
        $kipasDurasi
    ) {
        $existing = $this->findByDate($tanggal);

        if ($existing) {
            // ===============================
            // UPDATE
            // ===============================
            $stmt = $this->pdo->prepare("
                UPDATE laporan_harian
                SET 
                    jenis_tanaman = ?,
                    suhu_rata = ?,
                    kelembapan_rata = ?,
                    kelembapan_tanah_rata = ?,
                    pompa_durasi = ?,
                    kipas_durasi = ?
                WHERE tanggal = ?
            ");

            return $stmt->execute([
                $jenisTanaman,
                $suhuRata,
                $kelembapanRata,
                $kelembapanTanahRata,
                $pompaDurasi,
                $kipasDurasi,
                $tanggal
            ]);
        } else {
            // ===============================
            // INSERT
            // ===============================
  $stmt = $this->pdo->prepare("
    INSERT INTO laporan_harian
    (tanggal, jenis_tanaman, suhu_rata, kelembapan_rata, kelembapan_tanah_rata, pompa_durasi, kipas_durasi)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");


            return $stmt->execute([
                $tanggal,
                $jenisTanaman,
                $suhuRata,
                $kelembapanRata,
                $kelembapanTanahRata,
                $pompaDurasi,
                $kipasDurasi
            ]);
        }
    }

    /**
     * Generate laporan harian untuk tanggal hari ini
     *
     * @return bool
     */
    public function generateTodayReport()
    {
        $tanggal = date('Y-m-d');

        // ===============================
        // JENIS TANAMAN AKTIF
        // ===============================
        // NOTE:
        // Idealnya diambil dari tabel setting / tanaman aktif
        // Untuk sementara hardcode dulu
        // $jenisTanaman = 'selada';

        // ===============================
        // 1. RATA-RATA DATA SENSOR
        // ===============================
        $stmt = $this->pdo->prepare("
            SELECT 
                AVG(suhu) AS suhu_rata,
                AVG(kelembaban) AS kelembapan_rata
            FROM sensor_data
            WHERE DATE(created_at) = ?
        ");
        $stmt->execute([$tanggal]);
        $sensor = $stmt->fetch(PDO::FETCH_ASSOC);

        $suhuRata       = $sensor['suhu_rata'] ?? 0;
        $kelembapanRata = $sensor['kelembapan_rata'] ?? 0;
        $kelembapanTanahRata = $sensor['kelembapan_rata'] ?? 0;
        $jenisTanaman = $sensor['jenis_tanaman'] ?? 'auto';

        // ===============================
        // 2. DURASI POMPA & KIPAS (MENIT)
        // asumsi interval logging = 5 menit
        // ===============================
        $stmt2 = $this->pdo->prepare("
            SELECT 
                SUM(CASE WHEN pompa_status = 1 THEN 1 ELSE 0 END) * 5 AS pompa_durasi,
                SUM(CASE WHEN kipas_status = 1 THEN 1 ELSE 0 END) * 5 AS kipas_durasi
            FROM device_status
            WHERE DATE(last_updated) = ?
        ");
        $stmt2->execute([$tanggal]);
        $device = $stmt2->fetch(PDO::FETCH_ASSOC);

        $pompaDurasi = $device['pompa_durasi'] ?? 0;
        $kipasDurasi = $device['kipas_durasi'] ?? 0;

        // ===============================
        // 3. INSERT / UPDATE LAPORAN
        // ===============================
        return $this->createOrUpdate(
                $tanggal,
            $jenisTanaman,
            $suhuRata,
            $kelembapanRata,
            $kelembapanTanahRata,
            $pompaDurasi,
            $kipasDurasi
        );
    }

    /**
     * Ambil semua laporan harian
     *
     * @param string $order ASC | DESC
     * @return array
     */
    public function findAll($order = 'DESC')
    {
        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        $stmt = $this->pdo->query(
            "SELECT * FROM laporan_harian ORDER BY tanggal {$order}"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cari laporan berdasarkan tanggal
     *
     * @param string $tanggal (Y-m-d)
     * @return array|false
     */
    public function findByDate($tanggal)
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM laporan_harian WHERE tanggal = ?"
        );
        $stmt->execute([$tanggal]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
}
