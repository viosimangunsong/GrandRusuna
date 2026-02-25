<?php
include 'auth_mahasiswa.php';
include '../koneksi.php';

$user_id = $_SESSION['id_user'];

$q = mysqli_query($conn,"
SELECT b.status, k.nomor_kamar
FROM booking b
JOIN kamar k ON b.id_kamar = k.id_kamar
WHERE b.user_id='$user_id'
ORDER BY b.id_booking DESC
LIMIT 1
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Status Booking</title>
<style>
body{font-family:Arial;background:#f2f4f7;padding:40px}
.card{
    max-width:500px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,.1);
    text-align:center;
}
.badge{
    padding:10px 18px;
    border-radius:20px;
    color:white;
    font-weight:bold;
}
.pending{background:#f39c12}
.approve{background:#2ecc71}
.reject{background:#e74c3c}
a{display:block;margin-top:25px;text-decoration:none}
</style>
</head>

<body>

<div class="card">
<h2>Status Booking</h2>

<?php if(mysqli_num_rows($q)==0){ ?>
    <p>Belum ada booking</p>
<?php } else {
    $d=mysqli_fetch_assoc($q);
    if($d['status']=='Disetujui') $cls='approve';
    elseif($d['status']=='Ditolak') $cls='reject';
    else $cls='pending';
?>
    <p>Kamar: <b><?= $d['nomor_kamar'] ?></b></p>
    <span class="badge <?= $cls ?>"><?= $d['status'] ?></span>
<?php } ?>

<a href="dashboard.php">⬅ Kembali</a>
</div>

</body>
</html>
