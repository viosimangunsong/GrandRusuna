<?php
include '../koneksi.php';

$id = $_GET['id'];
$aksi = $_GET['aksi'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM booking WHERE id_booking='$id'
"));

if($aksi=='acc'){
mysqli_query($conn,"
UPDATE booking SET status='Disetujui' WHERE id_booking='$id'
");

mysqli_query($conn,"
INSERT INTO mahasiswa_booking
(user_id,id_kamar,npm,prodi,tanggal_masuk)
VALUES
('{$data['user_id']}','{$data['id_kamar']}','{$data['npm']}','{$data['prodi']}',NOW())
");
}

if($aksi=='tolak'){
mysqli_query($conn,"
UPDATE booking SET status='Ditolak' WHERE id_booking='$id'
");
}

header("Location:data_booking.php");
