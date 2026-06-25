<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<div class="card-header">

<div>
<h2>📊 Data Nilai Mahasiswa</h2>
<p>Manajemen Nilai Akademik Mahasiswa</p>
</div>

<a href="?page=nilai-create" class="btn btn-primary">
+ Input Nilai
</a>

</div>

<div class="table-responsive">

<table class="table">

<thead>

<tr>
<th>No</th>
<th>Mahasiswa</th>
<th>Mata Kuliah</th>
<th>Tugas</th>
<th>UTS</th>
<th>UAS</th>
<th>Nilai Akhir</th>
<th>Grade</th>
<th width="220">Aksi</th>
</tr>

</thead>

<tbody>

<?php if(!empty($nilai)): ?>

<?php $no=1; foreach($nilai as $n): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= htmlspecialchars($n['nama_mahasiswa']) ?></td>

<td><?= htmlspecialchars($n['nama_mk']) ?></td>

<td><?= $n['tugas'] ?></td>

<td><?= $n['uts'] ?></td>

<td><?= $n['uas'] ?></td>

<td>
<strong>
<?= $n['nilai_akhir'] ?>
</strong>
</td>

<td>

<?php
$badge='badge-primary';

if($n['grade']=='A') $badge='badge-success';
if($n['grade']=='D' || $n['grade']=='E') $badge='badge-danger';
?>

<span class="badge <?= $badge ?>">
<?= $n['grade'] ?>
</span>

</td>

<td>

<a href="?page=nilai-detail&id=<?= $n['id'] ?>"
class="btn btn-success">
Detail
</a>

<a href="?page=nilai-edit&id=<?= $n['id'] ?>"
class="btn btn-warning">
Edit
</a>

<a href="?page=nilai-delete&id=<?= $n['id'] ?>"
onclick="return confirm('Hapus data nilai?')"
class="btn btn-danger">
Hapus
</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="9" class="text-center">
Belum ada data nilai
</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>