 <?php
include 'header.php';
include 'sidebar.php';

$id = $_GET['id'];
$k = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM kamar WHERE id_kamar='$id'"));
?>

<h3>Edit Kamar</h3>

<form method="POST" action="kamar_update.php" class="card p-4 shadow">
<input type="hidden" name="id_kamar" value="<?= $k['id_kamar'] ?>">

<label>Status</label>
<select name="status" class="form-select">
<option value="Kosong" <?= $k['status']=='Kosong'?'selected':'' ?>>Kosong</option>
<option value="Terisi" <?= $k['status']=='Terisi'?'selected':'' ?>>Terisi</option>
</select>

<button class="btn btn-primary mt-3">Simpan</button>
<a href="data_kamar.php" class="btn btn-secondary mt-3">Kembali</a>
</form>

<?php include 'footer.php'; ?>
