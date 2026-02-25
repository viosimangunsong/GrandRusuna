<?php
include '../koneksi.php';

$id_booking = $_POST['id_booking'];
$id_kamar   = $_POST['id_kamar'];
$status     = $_POST['status'];

/* ambil data booking */
$b = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM booking WHERE id_booking='$id_booking'
"));

$user_id = $b['user_id'];

/* update status booking */
$update = mysqli_query($conn,"
UPDATE booking 
SET status='$status' 
WHERE id_booking='$id_booking'
");

if(!$update){
    die("Gagal update booking: ".mysqli_error($conn));
}

/* JIKA DISETUJUI */
if($status == 'Disetujui'){

    /* update kamar */
    mysqli_query($conn,"
    UPDATE kamar 
    SET status='Terisi' 
    WHERE id_kamar='$id_kamar'
    ");

    /* CEK APAKAH SUDAH ADA DI mahasiswa_booking */
    $cek = mysqli_query($conn,"
    SELECT * FROM mahasiswa_booking 
    WHERE user_id='$user_id'
    ");

    if(mysqli_num_rows($cek) == 0){
        mysqli_query($conn,"
        INSERT INTO mahasiswa_booking 
        (user_id, id_kamar, created_at)
        VALUES 
        ('$user_id', '$id_kamar', NOW())
        ");
    }
}

/* JIKA DITOLAK */
if($status == 'Ditolak'){
    mysqli_query($conn,"
    UPDATE kamar 
    SET status='Kosong' 
    WHERE id_kamar='$id_kamar'
    ");
}

header("Location: data_booking.php");
exit;
