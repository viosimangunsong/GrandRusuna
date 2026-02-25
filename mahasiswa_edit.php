 <?php
include 'header.php';
include 'sidebar.php';

$id=$_GET['id'];
$m=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id_user='$id'"));
?>

<h3>Edit Mahasiswi</h3>

<form method="POST" action="mahasiswa_update.php" class="card p-4 shadow">
<input type="hidden" name="id_user" value="<?= $m['id_user'] ?>">

<input type="text" name="nama" value="<?= $m['nama'] ?>" class="form-control" required>
<input type="email" name="email" value="<?= $m['email'] ?>" class="form-control mt-2" required>

<button class="btn btn-primary mt-3">Simpan</button>
<a href="data_mahasiswa.php" class="btn btn-secondary mt-3">Kembali</a>
</form>

<?php include 'footer.php'; ?>
