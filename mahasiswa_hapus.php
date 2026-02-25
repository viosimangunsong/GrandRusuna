 <?php
include '../koneksi.php';

$id=$_GET['id'];

$q=mysqli_query($conn,"SELECT * FROM booking WHERE user_id='$id'");
while($b=mysqli_fetch_assoc($q)){
    mysqli_query($conn,"UPDATE kamar SET status='Kosong' WHERE id_kamar='".$b['id_kamar']."'");
}

mysqli_query($conn,"DELETE FROM booking WHERE user_id='$id'");
mysqli_query($conn,"DELETE FROM users WHERE id_user='$id'");

header("Location: data_mahasiswa.php");
