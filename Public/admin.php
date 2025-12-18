<?php
session_start();
if ($_SESSION['level'] != 0) {
    header("Location: login.php");
}
?>

<h1>Halaman Admin</h1>
<p>Selamat datang, <?= $_SESSION['username']; ?></p>
<a href="logout.php">Logout</a>
