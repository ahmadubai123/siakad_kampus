<?php include __DIR__.'/../layouts/header.php'; ?>

<div class="container">

<div class="card">

<h2>Mata Kuliah Diambil</h2>

<table class="table">

<thead>
<tr>
<th>Kode</th>
<th>Mata Kuliah</th>
<th>SKS</th>
<th>Semester</th>
</tr>
</thead>

<tbody>

<?php foreach($matakuliah as $mk): ?>

<tr>

<td><?= $mk['kode']; ?></td>

<td><?= $mk['nama']; ?></td>

<td><?= $mk['sks']; ?></td>

<td><?= $mk['semester']; ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>