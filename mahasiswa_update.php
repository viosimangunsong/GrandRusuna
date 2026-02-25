 <?php
include '../koneksi.php';

mysqli_query($conn,"
UPDATE users SET 
nama='$_POST[nama]',
email='$_POST[email]'
WHERE id_user='$_POST[id_user]'
");

header("Location: data_mahasiswa.php");
