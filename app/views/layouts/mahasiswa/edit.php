<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<h2>Edit Mahasiswa</h2>

<form action="?page=mahasiswa-update" method="POST">

<input type="hidden" name="id" value="<?= $mahasiswa['id']; ?>">

<div class="form-group">
<label>NIM</label>
<input
type="text"
name="nim"
value="<?= $mahasiswa['nim']; ?>"
class="form-control"
required>
</div>

<div class="form-group">
<label>Nama</label>
<input
type="text"
name="nama"
value="<?= $mahasiswa['nama']; ?>"
class="form-control"
required>
</div>

<div class="form-group">
<label>Jurusan</label>
<input
type="text"
name="jurusan"
value="<?= $mahasiswa['jurusan']; ?>"
class="form-control"
required>
</div>

<div class="form-group">
<label>Email</label>
<input
type="email"
name="email"
value="<?= $mahasiswa['email']; ?>"
class="form-control"
required>
</div>

<div class="form-group">
<label>No HP</label>
<input
type="text"
name="no_hp"
value="<?= $mahasiswa['no_hp']; ?>"
class="form-control">
</div>

<button class="btn btn-warning">
Update
</button>

</form>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>