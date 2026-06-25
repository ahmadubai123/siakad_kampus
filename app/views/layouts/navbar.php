<nav class="top-navbar">

<div class="navbar-left">

<h2>
🎓 SIAKAD KAMPUS
</h2>

</div>

<div class="navbar-right">

<span class="user-info">

<i class="fas fa-user-circle"></i>

<?= $_SESSION['user']['nama'] ?? 'Guest'; ?>

</span>

<a href="?page=logout"
class="logout-btn">

<i class="fas fa-sign-out-alt"></i>

Logout

</a>

</div>

</nav>