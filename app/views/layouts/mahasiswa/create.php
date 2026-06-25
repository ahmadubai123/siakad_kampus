<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<h2>Tambah Mahasiswa</h2>

<form action="?page=mahasiswa-store" method="POST">

<div class="form-group">
<label>NIM</label>
<input type="text" name="nim" class="form-control" required>
</div>

<div class="form-group">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="form-group">
<label>Jurusan</label>
<input type="text" name="jurusan" class="form-control" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="form-group">
<label>No HP</label>
<input type="text" name="no_hp" class="form-control">
</div>

<button class="btn btn-primary">
Simpan
</button>

<a href="?page=mahasiswa" class="btn btn-danger">
Batal
</a>

</form>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>