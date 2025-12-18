<?php
header('Content-Type: application/json');

// ambil data dari GET
$suhu       = $_GET['suhu'] ?? 0;
$kelembaban = $_GET['kelembaban'] ?? 0;
$soil       = $_GET['soil'] ?? 0;
// var_dump($suhu, $kelembaban, $soil);die();   
// validasi
if ($suhu === null || $kelembaban === null || $soil === null) {
    echo json_encode([
        "status" => "error",
        "message" => "Parameter tidak lengkap. Kirim suhu, kelembaban, soil melalui GET."
    ]);
    exit;
}

// koneksi database
require_once __DIR__ . '/../../config/config.php';
// $database = new Database();
// $db = $database->getConnection();
$db = getDbConnection();
$conn = new mysqli("localhost", "root", "", "smart_green_house");

$jns_tanaman = $conn->query("SELECT jenis_tanaman FROM control_settings WHERE is_active = 1 ")->fetch_object();
$query = "INSERT INTO sensor_data (suhu, kelembaban, kelembaban_tanah, jenis_tanaman) VALUES (:suhu, :kelembaban, :kelembaban_tanah, :jenis_tanaman)";
$stmt = $db->prepare($query);
$stmt->bindParam(':suhu', $suhu);
$stmt->bindParam(':kelembaban', $kelembaban);
$stmt->bindParam(':kelembaban_tanah', $soil);
$stmt->bindParam(':jenis_tanaman', $jns_tanaman->jenis_tanaman);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan data"]);
}
