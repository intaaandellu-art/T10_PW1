<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 0) {
    header("Location: login.php");
    exit;
}
echo "<h1>Selamat Datang Admin di Halaman A</h1>";
echo "<a href='logout.php'>Logout</a>";
?>