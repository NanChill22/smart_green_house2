<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';

$response = [
    'mode' => 'auto',        // sementara auto, bisa ambil dari DB kalau sudah ada
    'batas_suhu' => 30,      // ambil dari DB jika sudah ada
    'batas_soil' => 40,      // ambil dari DB jika sudah ada
    'kipas' => 0,
    'pompa' => 0
];
header('Content-Type: application/json');
        try {
            $pdo = getDbConnection();
            $stmt = $pdo->query("SELECT * FROM control_settings WHERE is_active = 1");
            $status = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($status) {
                $response['mode']       = $status['mode'];
                $response['batas_suhu'] = (float)$status['batas_suhu'];
                $response['batas_soil'] = (int)$status['batas_soil'];
                $response['kipas']      = (int)$status['kipas'];
                $response['pompa']      = (int)$status['pompa'];
            } else {
                echo json_encode([
                    'mode'       => 'auto',
                    'batas_suhu' => 30,
                    'batas_soil' => 40,
                    'kipas'      => 0,
                    'pompa'      => 0
                ]);
            }            
        } catch (PDOException $e) {
            echo " <script>console_log( ".$e->getMessage(). ")</script>";
        }
        echo json_encode([
                "status" => "success",
                "response" => $response
            ]);
