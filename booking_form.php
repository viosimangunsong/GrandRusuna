<?php
include 'auth_mahasiswa.php';
include '../koneksi.php';

$user_id = $_SESSION['id_user'];
$nama = $_SESSION['nama'];

/* ambil email dari database (AMAN) */
$qUser = mysqli_query($conn,"SELECT email FROM users WHERE id_user='$user_id'");
$user = mysqli_fetch_assoc($qUser);
$email = $user['email'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Booking Rusunawa</title>

<style>
*{
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    margin:0;
    background:#f2f4f7;
}

/* CONTAINER */
.wrapper{
    max-width:100%;
    padding:40px 20px;
}

.card{
    max-width:600px;
    margin:0 auto;
    background:#fff;
    border-radius:24px;
    padding:40px;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
}

h2{
    text-align:center;
    margin-bottom:30px;
}

/* FORM */
.form-group{
    margin-bottom:18px;
}

label{
    display:block;
    margin-bottom:6px;
    font-size:14px;
    color:#444;
}

input, select{
    width:100%;
    padding:14px 16px;
    border-radius:14px;
    border:1px solid #ddd;
    font-size:14px;
    background:#fafafa;
}

input:focus, select:focus{
    outline:none;
    border-color:#0a84ff;
    background:#fff;
}

.file-box{
    padding:18px;
    border:2px dashed #0a84ff;
    border-radius:16px;
    background:#f5f9ff;
}

/* BUTTON */
button{
    width:100%;
    padding:16px;
    border:none;
    border-radius:18px;
    font-size:16px;
    background:#0a84ff;
    color:white;
    cursor:pointer;
    margin-top:10px;
}

button:hover{
    background:#006fe0;
}

.back{
    text-align:center;
    margin-top:25px;
}

.back a{
    text-decoration:none;
    color:#555;
}
</style>
</head>

<body>

<div class="wrapper">
<div class="card">

<h2>Form Pengajuan Booking Rusunawa</h2>

<form method="POST" action="booking_proses.php" enctype="multipart/form-data">

<input type="hidden" name="user_id" value="<?= $user_id ?>">

<div class="form-group">
<label>Nama Lengkap</label>
<input type="text" value="<?= $nama ?>" readonly>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" value="<?= $email ?>" readonly>
</div>

<div class="form-group">
<label>NPM</label>
<input type="text" name="npm" required>
</div>

<div class="form-group">
<label>Program Studi</label>
<input type="text" name="prodi" required>
</div>

<div class="form-group">
<label>Pilih Kamar</label>
<select name="id_kamar" required>
<option value="">-- Pilih Kamar --</option>
<?php
$q = mysqli_query($conn,"SELECT * FROM kamar WHERE status='Kosong'");
while($k=mysqli_fetch_assoc($q)){
?>
<option value="<?= $k['id_kamar'] ?>">
Kamar <?= $k['nomor_kamar'] ?> - Lantai <?= $k['lantai'] ?>
</option>
<?php } ?>
</select>
</div>

<div class="form-group">
<label>Upload KTM</label>
<div class="file-box">
<input type="file" name="ktm" required>
</div>
</div>

<div class="form-group">
<label>Upload KTP</label>
<div class="file-box">
<input type="file" name="ktp" required>
</div>
</div>

<button type="submit">Ajukan Booking</button>

</form>

<div class="back">
<a href="dashboard.php">← Kembali ke Dashboard</a>
</div>

</div>
</div>

</body>
</html>
