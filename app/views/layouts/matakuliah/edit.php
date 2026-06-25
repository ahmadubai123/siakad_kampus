<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<h2>✏️ Edit Mata Kuliah</h2>

<form action="?page=matakuliah-update" method="POST">

<input
type="hidden"
name="id"
value="<?= $matakuliah['id']; ?>">

<div class="form-group">

<label>Kode Mata Kuliah</label>

<input
type="text"
name="kode_mk"
value="<?= $matakuliah['kode_mk']; ?>"
class="form-control"
required>

</div>

<div class="form-group">

<label>Nama Mata Kuliah</label>

<input
type="text"
name="nama_mk"
value="<?= $matakuliah['nama_mk']; ?>"
class="form-control"
required>

</div>

<div class="form-group">

<label>SKS</label>

<input
type="number"
name="sks"
value="<?= $matakuliah['sks']; ?>"
class="form-control"
required>

</div>

<div class="form-group">

<label>Semester</label>

<input
type="number"
name="semester"
value="<?= $matakuliah['semester']; ?>"
class="form-control"
required>

</div>

<button class="btn btn-warning">
Update Data
</button>

</form>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>