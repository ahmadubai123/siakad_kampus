<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

    <div class="card">

        <div class="card-header">
            <h2>Data Mahasiswa</h2>

            <a href="?page=mahasiswa-create" class="btn btn-primary">
                + Tambah Mahasiswa
            </a>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Email</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if(!empty($mahasiswa)): ?>
                    <?php foreach($mahasiswa as $m): ?>

                    <tr>
                        <td><?= $m['nim']; ?></td>
                        <td><?= $m['nama']; ?></td>
                        <td><?= $m['jurusan']; ?></td>
                        <td><?= $m['email']; ?></td>

                        <td>

                            <a href="?page=mahasiswa-detail&id=<?= $m['id']; ?>" class="btn btn-success">
                                Detail
                            </a>

                            <a href="?page=mahasiswa-edit&id=<?= $m['id']; ?>" class="btn btn-warning">
                                Edit
                            </a>

                            <a href="?page=mahasiswa-delete&id=<?= $m['id']; ?>"
                               class="btn btn-danger"
                               onclick="return confirm('Hapus data?')">
                                Hapus
                            </a>

                        </td>
                    </tr>

                    <?php endforeach; ?>
                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>