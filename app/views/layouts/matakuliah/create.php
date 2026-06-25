<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<h2>➕ Tambah Mata Kuliah</h2>

<form action="?page=matakuliah-store" method="POST">

<div class="form-group">
<label>Kode Mata Kuliah</label>
<input
type="text"
name="kode_mk"
class="form-control"
required>
</div>

<div class="form-group">
<label>Nama Mata Kuliah</label>
<input
type="text"
name="nama_mk"
class="form-control"
required>
</div>

<div class="form-group">
<label>SKS</label>
<input
type="number"
name="sks"
class="form-control"
required>
</div>

<div class="form-group">
<label>Semester</label>
<input
type="number"
name="semester"
class="form-control"
required>
</div>

<button type="submit" class="btn btn-primary">
Simpan Data
</button>

<a href="?page=matakuliah"
class="btn btn-danger">
Kembali
</a>

</form>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>