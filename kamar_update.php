 <?php
include '../koneksi.php';

$id = $_POST['id_kamar'];
$status = $_POST['status'];

mysqli_query($conn,"UPDATE kamar SET status='$status' WHERE id_kamar='$id'");

header("Location: data_kamar.php");
