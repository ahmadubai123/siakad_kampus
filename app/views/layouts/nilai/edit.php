<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<h2>✏️ Edit Nilai</h2>

<form action="?page=nilai-update" method="POST">

<input type="hidden"
name="id"
value="<?= $nilai['id'] ?>">

<div class="form-group">

<label>Tugas</label>

<input
type="number"
name="tugas"
value="<?= $nilai['tugas'] ?>"
class="form-control"
required>

</div>

<div class="form-group">

<label>UTS</label>

<input
type="number"
name="uts"
value="<?= $nilai['uts'] ?>"
class="form-control"
required>

</div>

<div class="form-group">

<label>UAS</label>

<input
type="number"
name="uas"
value="<?= $nilai['uas'] ?>"
class="form-control"
required>

</div>

<button class="btn btn-warning">
Update Nilai
</button>

</form>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>