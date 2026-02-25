<?php
include 'header.php';
include 'sidebar.php';
include '../koneksi.php';

$id = $_GET['id'];
$b  = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM booking WHERE id_booking='$id'
"));
?>

<div class="card shadow p-4 col-md-6">
<h4 class="mb-3">Proses Booking</h4>

<form method="POST" action="booking_update.php">
<input type="hidden" name="id_booking" value="<?= $b['id_booking'] ?>">
<input type="hidden" name="id_kamar" value="<?= $b['id_kamar'] ?>">

<label>Status Booking</label>
<select name="status" class="form-select mb-3" required>
<option value="Pending" <?= $b['status']=='Pending'?'selected':'' ?>>Pending</option>
<option value="Disetujui" <?= $b['status']=='Disetujui'?'selected':'' ?>>Disetujui</option>
<option value="Ditolak" <?= $b['status']=='Ditolak'?'selected':'' ?>>Ditolak</option>
</select>

<button class="btn btn-success">Simpan</button>
<a href="data_booking.php" class="btn btn-secondary">Kembali</a>
</form>
</div>

<?php include 'footer.php'; ?>
