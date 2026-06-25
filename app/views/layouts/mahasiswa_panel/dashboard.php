<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

    <div class="card">

        <h1>
            Selamat Datang,
            <?= $_SESSION['user']['nama'] ?? 'Mahasiswa'; ?>
        </h1>

        <p>
            Sistem Informasi Akademik Mahasiswa
        </p>

    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Mata Kuliah</h3>
            <h1>8</h1>
        </div>

        <div class="card">
            <h3>SKS Diambil</h3>
            <h1>24</h1>
        </div>

        <div class="card">
            <h3>IPK</h3>
            <h1>3.75</h1>
        </div>

    </div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>