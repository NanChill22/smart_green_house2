<?php

class DeviceStatus {
    private $conn;
    private $table_name = "device_status";

    public $id;
    public $pompa_status;
    public $kipas_status;
    public $last_updated;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Read current device status
    public function read() {
        $query = "SELECT id, pompa_status, kipas_status, last_updated FROM " . $this->table_name . " LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->id = $row['id'];
            $this->pompa_status = $row['pompa_status'];
            $this->kipas_status = $row['kipas_status'];
            $this->last_updated = $row['last_updated'];
        }

        return $stmt;
    }
    public function getTanamanActive()
    {
        $koneksi = new mysqli('localhost', 'root', '', 'smart_green_house');

        if ($koneksi->connect_error) {
            die('Koneksi database gagal: ' . $koneksi->connect_error);
        }
        $query = "SELECT jenis_tanaman, batas_suhu, batas_soil FROM control_settings where is_active = 1";
        $result = $koneksi->query($query);
        $row = null;

        if ($result && $row = $result->fetch_assoc()) {
            // Set property objek jika perlu
            $this->id = $row['jenis_tanaman'];
            $this->pompa_status = $row['batas_suhu'];
            $this->kipas_status = $row['batas_soil'];
        }
        $koneksi->close();
        return $row;
    }
    public function createTanaman($nama_tanaman, $batas_suhu, $batas_soil)
    {
        $koneksi = new mysqli('localhost', 'root', '', 'smart_green_house');

        if ($koneksi->connect_error) {
            die('Koneksi database gagal: ' . $koneksi->connect_error);
        }
        $query = "INSERT INTO control_settings (jenis_tanaman, batas_suhu, batas_soil) VALUES ('$nama_tanaman', $batas_suhu, $batas_soil);";
        $result = $koneksi->query($query);
        $koneksi->close();
        return $result;
    }


    // Update pompa status
    public function updatePompaStatus($status) {
        $query = "UPDATE " . $this->table_name . " SET pompa_status = :status WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // sanitize
        $this->id = htmlspecialchars(strip_tags($this->id));
        $status = htmlspecialchars(strip_tags($status));

        // bind new values
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Update kipas status
    public function updateKipasStatus($status) {
        $query = "UPDATE " . $this->table_name . " SET kipas_status = :status WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // sanitize
        $this->id = htmlspecialchars(strip_tags($this->id));
        $status = htmlspecialchars(strip_tags($status));

        // bind new values
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function getAllTanaman() {
        $stmt = $this->conn->prepare("SELECT id, jenis_tanaman FROM control_settings ORDER BY jenis_tanaman ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function hapusTanamanById($id) {
        $stmt = $this->conn->prepare("DELETE FROM control_settings WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
