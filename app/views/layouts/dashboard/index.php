<?php
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';

$user = $_SESSION['user'] ?? null;

$nama = $user['nama'] ?? 'Administrator';
$role = $user['role'] ?? 'admin';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIAKAD Kampus</title>

    <link rel="stylesheet" href="public/assets/css/style.css">
    <link rel="stylesheet" href="public/assets/css/dashboard.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-header">
            <h2>SIAKAD</h2>
        </div>

        <ul class="sidebar-menu">

            <li>
                <a href="?page=dashboard" class="active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="?page=mahasiswa">
                    <i class="fas fa-user-graduate"></i>
                    <span>Mahasiswa</span>
                </a>
            </li>

            <li>
                <a href="?page=matakuliah">
                    <i class="fas fa-book"></i>
                    <span>Mata Kuliah</span>
                </a>
            </li>

            <li>
                <a href="?page=nilai">
                    <i class="fas fa-award"></i>
                    <span>Nilai</span>
                </a>
            </li>

            <li>
                <a href="?page=logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>

        </ul>

    </aside>

    <!-- CONTENT -->
    <main class="main-content">

        <div class="topbar">

            <div>
                <h3>Dashboard</h3>
                <small>Selamat datang, <?= htmlspecialchars($nama) ?></small>
            </div>

            <div class="topbar-right">
                <span class="badge badge-admin">
                    <?= strtoupper($role) ?>
                </span>
            </div>

        </div>

        <div class="content">

            <!-- STATISTIC -->
            <div class="cards">

                <div class="card">
                    <div class="card-title">
                        Total Mahasiswa
                    </div>

                    <div class="card-value">
                        120
                    </div>
                </div>

                <div class="card">
                    <div class="card-title">
                        Mata Kuliah
                    </div>

                    <div class="card-value">
                        35
                    </div>
                </div>

                <div class="card">
                    <div class="card-title">
                        Data Nilai
                    </div>

                    <div class="card-value">
                        560
                    </div>
                </div>

                <div class="card">
                    <div class="card-title">
                        User Aktif
                    </div>

                    <div class="card-value">
                        121
                    </div>
                </div>

            </div>

            <!-- CHART -->
            <div class="chart-container">

                <h3 style="margin-bottom:20px;">
                    Statistik Akademik
                </h3>

                <canvas id="dashboardChart"></canvas>

            </div>

            <!-- TABEL -->
            <div class="table-container" style="margin-top:25px;">

                <h3 style="margin-bottom:15px;">
                    Aktivitas Terbaru
                </h3>

                <table>

                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Nilai</th>
                        <th>Grade</th>
                    </tr>
                    </thead>

                    <tbody>

                    <tr>
                        <td>1</td>
                        <td>Budi Santoso</td>
                        <td>Basis Data</td>
                        <td>90</td>
                        <td>A</td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Andi Wijaya</td>
                        <td>Pemrograman Web</td>
                        <td>88</td>
                        <td>A</td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Siti Rahma</td>
                        <td>Algoritma</td>
                        <td>85</td>
                        <td>B</td>
                    </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

<script src="public/assets/js/chart.js"></script>
<script src="public/assets/js/dashboard.js"></script>

</body>
</html>