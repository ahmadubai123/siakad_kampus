<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<h2>📝 Input Nilai Mahasiswa</h2>

<form action="?page=nilai-store" method="POST">

<div class="form-group">

<label>Mahasiswa</label>

<select name="mahasiswa_id" class="form-control" required>

<option value="">
-- Pilih Mahasiswa --
</option>

<?php foreach($mahasiswa as $m): ?>

<option value="<?= $m['id'] ?>">
<?= $m['nim'] ?> - <?= $m['nama'] ?>
</option>

<?php endforeach; ?>

</select>

</div>

<div class="form-group">

<label>Mata Kuliah</label>

<select name="mata_kuliah_id" class="form-control" required>

<option value="">
-- Pilih Mata Kuliah --
</option>

<?php foreach($matakuliah as $mk): ?>

<option value="<?= $mk['id'] ?>">
<?= $mk['kode_mk'] ?> - <?= $mk['nama_mk'] ?>
</option>

<?php endforeach; ?>

</select>

</div>

<div class="form-group">
<label>Nilai Tugas</label>
<input type="number" name="tugas" class="form-control" required>
</div>

<div class="form-group">
<label>Nilai UTS</label>
<input type="number" name="uts" class="form-control" required>
</div>

<div class="form-group">
<label>Nilai UAS</label>
<input type="number" name="uas" class="form-control" required>
</div>

<button type="submit" class="btn btn-primary">
Simpan Nilai
</button>

<a href="?page=nilai" class="btn btn-danger">
Kembali
</a>

</form>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>