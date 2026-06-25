<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/auth.php';

class MataKuliahController
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    /**
     * Ambil semua mata kuliah
     */
    public function getAll()
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM mata_kuliah
            ORDER BY semester ASC, nama_mk ASC
        ");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cari mata kuliah berdasarkan ID
     */
    public function findById($id)
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM mata_kuliah
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Cari berdasarkan kode MK
     */
    public function findByKode($kode_mk)
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM mata_kuliah
            WHERE kode_mk = :kode_mk
            LIMIT 1
        ");

        $stmt->execute([
            ':kode_mk' => $kode_mk
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Tambah mata kuliah
     */
    public function create($data)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO mata_kuliah
            (
                kode_mk,
                nama_mk,
                sks,
                semester
            )
            VALUES
            (
                :kode_mk,
                :nama_mk,
                :sks,
                :semester
            )
        ");

        return $stmt->execute([
            ':kode_mk'  => $data['kode_mk'],
            ':nama_mk'  => $data['nama_mk'],
            ':sks'      => $data['sks'],
            ':semester' => $data['semester']
        ]);
    }

    /**
     * Update mata kuliah
     */
    public function update($id, $data)
    {
        $stmt = $this->conn->prepare("
            UPDATE mata_kuliah
            SET
                kode_mk = :kode_mk,
                nama_mk = :nama_mk,
                sks = :sks,
                semester = :semester
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id'       => $id,
            ':kode_mk'  => $data['kode_mk'],
            ':nama_mk'  => $data['nama_mk'],
            ':sks'      => $data['sks'],
            ':semester' => $data['semester']
        ]);
    }

    /**
     * Hapus mata kuliah
     */
    public function delete($id)
    {
        $stmt = $this->conn->prepare("
            DELETE FROM mata_kuliah
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    /**
     * Total mata kuliah
     */
    public function count()
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) AS total
            FROM mata_kuliah
        ");

        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['total'];
    }

    /**
     * Mata kuliah per semester
     */
    public function getBySemester($semester)
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM mata_kuliah
            WHERE semester = :semester
            ORDER BY nama_mk ASC
        ");

        $stmt->execute([
            ':semester' => $semester
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}