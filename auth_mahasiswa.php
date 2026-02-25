<?php
session_start();

// BELUM LOGIN
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

// BUKAN MAHASISWA
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'mahasiswi') {
    header("Location: ../login.php");
    exit;
}
