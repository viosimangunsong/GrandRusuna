 <?php
include 'auth_mahasiswa.php';
include '../koneksi.php';

$user_id = $_SESSION['id_user'];
$email   = $_POST['email'];
$npm     = $_POST['npm'];
$prodi   = $_POST['prodi'];
$id_kamar= $_POST['id_kamar'];

mysqli_query($conn,"
INSERT INTO booking (user_id,id_kamar,npm,prodi,email,status)
VALUES ('$user_id','$id_kamar','$npm','$prodi','$email','Pending')
");

// UPLOAD FILE
$folder = "../uploads/";

foreach(['ktm','ktp'] as $t){
    $nama = time()."_".$t."_".$_FILES[$t]['name'];
    move_uploaded_file($_FILES[$t]['tmp_name'],$folder.$nama);

    mysqli_query($conn,"
    INSERT INTO files (user_id,nama_file,tipe_file,path_file)
    VALUES ('$user_id','$nama','$t','uploads/$nama')
    ");
}

header("Location: dashboard.php");
exit;
