<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

class DashboardController
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    /**
     * Total User
     */
    public function totalUsers()
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) AS total
            FROM users
        ");

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    /**
     * Total Mahasiswa
     */
    public function totalMahasiswa()
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) AS total
            FROM mahasiswa
        ");

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    /**
     * Total Mata Kuliah
     */
    public function totalMataKuliah()
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) AS total
            FROM mata_kuliah
        ");

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    /**
     * Total Nilai
     */
    public function totalNilai()
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) AS total
            FROM nilai
        ");

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    /**
     * Rata-rata Nilai
     */
    public function rataNilai()
    {
        $stmt = $this->conn->prepare("
            SELECT ROUND(AVG(nilai_akhir),2) AS rata_rata
            FROM nilai
        ");

        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['rata_rata'] ?? 0;
    }

    /**
     * Data Dashboard
     */
    public function getDashboardData()
    {
        return [
            'total_users'        => $this->totalUsers(),
            'total_mahasiswa'    => $this->totalMahasiswa(),
            'total_matakuliah'   => $this->totalMataKuliah(),
            'total_nilai'        => $this->totalNilai(),
            'rata_rata_nilai'    => $this->rataNilai()
        ];
    }
}