<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<h2>Nilai Mahasiswa</h2>

<table class="table">

<thead>

<tr>

<th>Mata Kuliah</th>
<th>UTS</th>
<th>UAS</th>
<th>Tugas</th>
<th>Nilai Akhir</th>
<th>Grade</th>

</tr>

</thead>

<tbody>

<?php foreach($nilai as $n): ?>

<tr>

<td><?= $n['mata_kuliah']; ?></td>

<td><?= $n['uts']; ?></td>

<td><?= $n['uas']; ?></td>

<td><?= $n['tugas']; ?></td>

<td><?= $n['nilai_akhir']; ?></td>

<td>
<span class="badge badge-success">
<?= $n['grade']; ?>
</span>
</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>