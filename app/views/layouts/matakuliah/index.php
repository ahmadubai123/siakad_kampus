<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

    <div class="card">

        <div class="card-header">

            <div>
                <h2>📚 Data Mata Kuliah</h2>
                <p>Manajemen Data Mata Kuliah Kampus</p>
            </div>

            <a href="?page=matakuliah-create" class="btn btn-primary">
                + Tambah Mata Kuliah
            </a>

        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th width="220">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                <?php if(!empty($matakuliah)): ?>

                    <?php $no=1; foreach($matakuliah as $mk): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td><?= htmlspecialchars($mk['kode_mk']) ?></td>

                        <td><?= htmlspecialchars($mk['nama_mk']) ?></td>

                        <td><?= htmlspecialchars($mk['sks']) ?></td>

                        <td><?= htmlspecialchars($mk['semester']) ?></td>

                        <td>

                            <a href="?page=matakuliah-detail&id=<?= $mk['id'] ?>"
                               class="btn btn-success">
                               Detail
                            </a>

                            <a href="?page=matakuliah-edit&id=<?= $mk['id'] ?>"
                               class="btn btn-warning">
                               Edit
                            </a>

                            <a href="?page=matakuliah-delete&id=<?= $mk['id'] ?>"
                               onclick="return confirm('Yakin hapus data?')"
                               class="btn btn-danger">
                               Hapus
                            </a>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="text-center">
                            Data mata kuliah belum tersedia
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>