<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<h2>📖 Detail Mata Kuliah</h2>

<table class="table">

<tr>
<th width="250">Kode Mata Kuliah</th>
<td><?= $matakuliah['kode_mk']; ?></td>
</tr>

<tr>
<th>Nama Mata Kuliah</th>
<td><?= $matakuliah['nama_mk']; ?></td>
</tr>

<tr>
<th>Jumlah SKS</th>
<td><?= $matakuliah['sks']; ?></td>
</tr>

<tr>
<th>Semester</th>
<td><?= $matakuliah['semester']; ?></td>
</tr>

</table>

<br>

<a href="?page=matakuliah"
class="btn btn-primary">
Kembali
</a>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>