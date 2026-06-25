<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/auth.php';

class NilaiController
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    /**
     * Hitung nilai akhir
     * Tugas 30%
     * UTS 30%
     * UAS 40%
     */
    private function hitungNilaiAkhir($tugas, $uts, $uas)
    {
        return round(
            ($tugas * 0.30) +
            ($uts * 0.30) +
            ($uas * 0.40),
            2
        );
    }

    /**
     * Konversi grade
     */
    private function getGrade($nilai)
    {
        if ($nilai >= 85) return 'A';
        if ($nilai >= 75) return 'B';
        if ($nilai >= 65) return 'C';
        if ($nilai >= 50) return 'D';

        return 'E';
    }

    /**
     * Ambil semua nilai
     */
    public function getAll()
    {
        $stmt = $this->conn->prepare("
            SELECT
                n.*,
                m.nim,
                m.nama,
                mk.kode_mk,
                mk.nama_mk
            FROM nilai n
            INNER JOIN mahasiswa m
                ON n.mahasiswa_id = m.id
            INNER JOIN mata_kuliah mk
                ON n.mata_kuliah_id = mk.id
            ORDER BY n.id DESC
        ");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Detail nilai
     */
    public function findById($id)
    {
        $stmt = $this->conn->prepare("
            SELECT *
            FROM nilai
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Nilai per mahasiswa
     */
    public function getByMahasiswa($mahasiswa_id)
    {
        $stmt = $this->conn->prepare("
            SELECT
                n.*,
                mk.kode_mk,
                mk.nama_mk,
                mk.sks
            FROM nilai n
            INNER JOIN mata_kuliah mk
                ON n.mata_kuliah_id = mk.id
            WHERE n.mahasiswa_id = :mahasiswa_id
            ORDER BY mk.semester ASC
        ");

        $stmt->execute([
            ':mahasiswa_id' => $mahasiswa_id
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Tambah nilai
     */
    public function create($data)
    {
        $nilaiAkhir = $this->hitungNilaiAkhir(
            $data['tugas'],
            $data['uts'],
            $data['uas']
        );

        $grade = $this->getGrade($nilaiAkhir);

        $stmt = $this->conn->prepare("
            INSERT INTO nilai
            (
                mahasiswa_id,
                mata_kuliah_id,
                tugas,
                uts,
                uas,
                nilai_akhir,
                grade
            )
            VALUES
            (
                :mahasiswa_id,
                :mata_kuliah_id,
                :tugas,
                :uts,
                :uas,
                :nilai_akhir,
                :grade
            )
        ");

        return $stmt->execute([
            ':mahasiswa_id'   => $data['mahasiswa_id'],
            ':mata_kuliah_id' => $data['mata_kuliah_id'],
            ':tugas'          => $data['tugas'],
            ':uts'            => $data['uts'],
            ':uas'            => $data['uas'],
            ':nilai_akhir'    => $nilaiAkhir,
            ':grade'          => $grade
        ]);
    }

    /**
     * Update nilai
     */
    public function update($id, $data)
    {
        $nilaiAkhir = $this->hitungNilaiAkhir(
            $data['tugas'],
            $data['uts'],
            $data['uas']
        );

        $grade = $this->getGrade($nilaiAkhir);

        $stmt = $this->conn->prepare("
            UPDATE nilai
            SET
                mahasiswa_id = :mahasiswa_id,
                mata_kuliah_id = :mata_kuliah_id,
                tugas = :tugas,
                uts = :uts,
                uas = :uas,
                nilai_akhir = :nilai_akhir,
                grade = :grade
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id'             => $id,
            ':mahasiswa_id'   => $data['mahasiswa_id'],
            ':mata_kuliah_id' => $data['mata_kuliah_id'],
            ':tugas'          => $data['tugas'],
            ':uts'            => $data['uts'],
            ':uas'            => $data['uas'],
            ':nilai_akhir'    => $nilaiAkhir,
            ':grade'          => $grade
        ]);
    }

    /**
     * Hapus nilai
     */
    public function delete($id)
    {
        $stmt = $this->conn->prepare("
            DELETE FROM nilai
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    /**
     * Total nilai
     */
    public function count()
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) AS total
            FROM nilai
        ");

        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['total'];
    }

    /**
     * Rata-rata nilai kampus
     */
    public function rataRata()
    {
        $stmt = $this->conn->prepare("
            SELECT ROUND(AVG(nilai_akhir),2) AS rata_rata
            FROM nilai
        ");

        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['rata_rata'] ?? 0;
    }
}