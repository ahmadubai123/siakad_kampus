<?php

require_once __DIR__ . '/../config/database.php';

class Mahasiswa
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    /**
     * Ambil semua data mahasiswa
     */
    public function getAll()
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM mahasiswa
            ORDER BY id DESC
        ");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cari mahasiswa berdasarkan ID
     */
    public function findById($id)
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM mahasiswa
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Cari mahasiswa berdasarkan NIM
     */
    public function findByNim($nim)
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM mahasiswa
            WHERE nim = :nim
            LIMIT 1
        ");

        $stmt->execute([
            ':nim' => $nim
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Tambah mahasiswa
     */
    public function create($data)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO mahasiswa
            (
                user_id,
                nim,
                nama,
                jenis_kelamin,
                prodi,
                angkatan,
                no_hp,
                alamat
            )
            VALUES
            (
                :user_id,
                :nim,
                :nama,
                :jenis_kelamin,
                :prodi,
                :angkatan,
                :no_hp,
                :alamat
            )
        ");

        return $stmt->execute([
            ':user_id'       => $data['user_id'],
            ':nim'           => $data['nim'],
            ':nama'          => $data['nama'],
            ':jenis_kelamin' => $data['jenis_kelamin'],
            ':prodi'         => $data['prodi'],
            ':angkatan'      => $data['angkatan'],
            ':no_hp'         => $data['no_hp'],
            ':alamat'        => $data['alamat']
        ]);
    }

    /**
     * Update mahasiswa
     */
    public function update($id, $data)
    {
        $stmt = $this->conn->prepare("
            UPDATE mahasiswa
            SET
                nim = :nim,
                nama = :nama,
                jenis_kelamin = :jenis_kelamin,
                prodi = :prodi,
                angkatan = :angkatan,
                no_hp = :no_hp,
                alamat = :alamat
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id'            => $id,
            ':nim'           => $data['nim'],
            ':nama'          => $data['nama'],
            ':jenis_kelamin' => $data['jenis_kelamin'],
            ':prodi'         => $data['prodi'],
            ':angkatan'      => $data['angkatan'],
            ':no_hp'         => $data['no_hp'],
            ':alamat'        => $data['alamat']
        ]);
    }

    /**
     * Hapus mahasiswa
     */
    public function delete($id)
    {
        $stmt = $this->conn->prepare("
            DELETE FROM mahasiswa
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    /**
     * Hitung total mahasiswa
     */
    public function count()
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) AS total
            FROM mahasiswa
        ");

        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['total'];
    }

    /**
     * Ambil profil mahasiswa berdasarkan user_id
     */
    public function findByUserId($userId)
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM mahasiswa
            WHERE user_id = :user_id
            LIMIT 1
        ");

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}