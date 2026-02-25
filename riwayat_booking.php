<?php
include 'auth_mahasiswa.php';
include '../koneksi.php';

$user_id = $_SESSION['id_user'];

$q = mysqli_query($conn,"
SELECT b.status, k.nomor_kamar, b.id_booking
FROM booking b
JOIN kamar k ON b.id_kamar=k.id_kamar
WHERE b.user_id='$user_id'
ORDER BY b.id_booking DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Riwayat Booking</title>
<style>
body{font-family:Arial;background:#f2f4f7;padding:40px}
table{
    width:100%;
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.1);
}
th,td{padding:14px;text-align:center}
th{background:#0a84ff;color:white}
tr:nth-child(even){background:#f4f7fb}
</style>
</head>

<body>

<h2>Riwayat Booking</h2>

<table>
<tr>
<th>No</th>
<th>Kamar</th>
<th>Status</th>
</tr>

<?php
$no=1;
if(mysqli_num_rows($q)==0){
    echo "<tr><td colspan='3'>Belum ada data</td></tr>";
}
while($d=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nomor_kamar'] ?></td>
<td><?= $d['status'] ?></td>
</tr>
<?php } ?>
</table>

<br>
<a href="dashboard.php">⬅ Kembali</a>

</body>
</html>
