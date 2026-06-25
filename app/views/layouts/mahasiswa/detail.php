<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<h2>Detail Mahasiswa</h2>

<table class="table">

<tr>
<th width="200">NIM</th>
<td><?= $mahasiswa['nim']; ?></td>
</tr>

<tr>
<th>Nama</th>
<td><?= $mahasiswa['nama']; ?></td>
</tr>

<tr>
<th>Jurusan</th>
<td><?= $mahasiswa['jurusan']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?= $mahasiswa['email']; ?></td>
</tr>

<tr>
<th>No HP</th>
<td><?= $mahasiswa['no_hp']; ?></td>
</tr>

</table>

<br>

<a href="?page=mahasiswa" class="btn btn-primary">
Kembali
</a>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>