<?php include 'header.php'; include 'sidebar.php'; ?>

<h3 class="mb-4">Data Booking Mahasiswi</h3>

<table class="table table-bordered table-hover align-middle text-center">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Nama</th>
<th>Kamar</th>
<th>Status</th>
<th>Berkas</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$no=1;
$q=mysqli_query($conn,"
SELECT b.*,u.nama,u.id_user,k.nomor_kamar
FROM booking b
JOIN users u ON b.user_id=u.id_user
JOIN kamar k ON b.id_kamar=k.id_kamar
ORDER BY b.id_booking DESC
");

while($b=mysqli_fetch_assoc($q)){
$st = $b['status'] ?: 'Pending';
$badge = $st=='Disetujui'?'success':($st=='Ditolak'?'danger':'warning');
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $b['nama'] ?></td>
<td><?= $b['nomor_kamar'] ?></td>
<td><span class="badge bg-<?= $badge ?>"><?= $st ?></span></td>

<td>
<button class="btn btn-info btn-sm" data-bs-toggle="modal"
data-bs-target="#file<?= $b['id_booking'] ?>">
Lihat
</button>
</td>

<td>
<a href="booking_edit.php?id=<?= $b['id_booking'] ?>"
class="btn btn-primary btn-sm">Proses</a>
</td>
</tr>

<!-- MODAL -->
<div class="modal fade" id="file<?= $b['id_booking'] ?>">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content p-4">

<h5>Berkas Mahasiswi</h5>

<?php
$f=mysqli_query($conn,"
SELECT * FROM files WHERE user_id='{$b['id_user']}'
");

if(mysqli_num_rows($f)==0){
    echo "<p class='text-danger'>Berkas belum diupload</p>";
}

while($file=mysqli_fetch_assoc($f)){
?>
<p>
<b><?= strtoupper($file['tipe_file']) ?></b><br>
<a href="../<?= $file['path_file'] ?>" target="_blank"
class="btn btn-outline-primary btn-sm mt-1">Lihat</a>
</p>
<?php } ?>

<button class="btn btn-secondary mt-3" data-bs-dismiss="modal">Tutup</button>

</div>
</div>
</div>

<?php } ?>
</tbody>
</table>

<?php include 'footer.php'; ?>
