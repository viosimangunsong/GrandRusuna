<?php
session_start();
if ($_SESSION['role'] != 'mahasiswi') {
    header("Location: ../login.php");
}
?>
<h1>Dashboard Mahasiswi</h1>
<a href="../logout.php">Logout</a>
