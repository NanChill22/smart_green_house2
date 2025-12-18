<?php

require_once __DIR__ . '/../../config/config.php';

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDbConnection();
    }

    /**
     * ===============================
     * Cari user berdasarkan email
     * ===============================
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("
            SELECT id, nama, email, password, role, created_at
            FROM users
            WHERE email = :email
            LIMIT 1
        ");

        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * ===============================
     * Cari user berdasarkan ID
     * ===============================
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT id, nama, email, role, created_at
            FROM users
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * ===============================
     * Buat user baru
     * ===============================
     */
    public function create(
        string $nama,
        string $email,
        string $password,
        string $role = 'petani'
    ): int {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("
            INSERT INTO users (nama, email, password, role)
            VALUES (:nama, :email, :password, :role)
        ");

        $stmt->execute([
            ':nama'     => $nama,
            ':email'    => $email,
            ':password' => $hashedPassword,
            ':role'     => $role
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * ===============================
     * Update nama user
     * ===============================
     */
    public function updateName(int $id, string $nama): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET nama = :nama
            WHERE id = :id
        ");

        return $stmt->execute([
            ':nama' => $nama,
            ':id'   => $id
        ]);
    }

    /**
     * ===============================
     * Update password user
     * ===============================
     */
    public function updatePassword(int $id, string $password): bool
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("
            UPDATE users
            SET password = :password
            WHERE id = :id
        ");

        return $stmt->execute([
            ':password' => $hashedPassword,
            ':id'       => $id
        ]);
    }

    /**
     * ===============================
     * Hapus user
     * ===============================
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM users
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}
