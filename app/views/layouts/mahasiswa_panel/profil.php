<?php include __DIR__.'/../layouts/header.php'; ?>

<?php
$user = $_SESSION['user'];
?>

<div class="container">

<div class="card">

<h2>Profil Mahasiswa</h2>

<table class="table">

<tr>
<th width="200">Nama</th>
<td><?= $user['nama']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?= $user['email']; ?></td>
</tr>

<tr>
<th>Role</th>
<td><?= strtoupper($user['role']); ?></td>
</tr>

<tr>
<th>Login Terakhir</th>
<td><?= date('d-m-Y H:i'); ?></td>
</tr>

</table>

<br>

<a href="?page=logout" class="btn btn-danger">
Logout
</a>

</div>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>