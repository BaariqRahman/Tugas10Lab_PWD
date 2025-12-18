<?php
session_start();
if ($_SESSION['level'] != 1) {
    header("Location: login.php");
}
?>

<h1>Halaman User</h1>
<p>Selamat datang, <?= $_SESSION['username']; ?></p>
<a href="logout.php">Logout</a>
