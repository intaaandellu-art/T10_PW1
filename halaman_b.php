<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 1) {
    header("Location: login.php");
    exit;
}
echo "<h1>Selamat Datang User di Halaman B</h1>";
echo "<a href='logout.php'>Logout</a>";
?>