<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<h2>📖 Detail Nilai Mahasiswa</h2>

<table class="table">

<tr>
<th width="250">Mahasiswa</th>
<td><?= $nilai['nama_mahasiswa'] ?></td>
</tr>

<tr>
<th>Mata Kuliah</th>
<td><?= $nilai['nama_mk'] ?></td>
</tr>

<tr>
<th>Tugas</th>
<td><?= $nilai['tugas'] ?></td>
</tr>

<tr>
<th>UTS</th>
<td><?= $nilai['uts'] ?></td>
</tr>

<tr>
<th>UAS</th>
<td><?= $nilai['uas'] ?></td>
</tr>

<tr>
<th>Nilai Akhir</th>
<td>
<strong>
<?= $nilai['nilai_akhir'] ?>
</strong>
</td>
</tr>

<tr>
<th>Grade</th>
<td>

<span class="badge badge-success">
<?= $nilai['grade'] ?>
</span>

</td>
</tr>

</table>

<br>

<a href="?page=nilai"
class="btn btn-primary">
Kembali
</a>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>