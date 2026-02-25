 <?php include 'header.php'; include 'sidebar.php'; ?>

<h3 class="mb-4">Mahasiswi Penghuni Rusunawa</h3>

<table class="table table-bordered table-hover">
<thead class="table-dark text-center">
<tr>
<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>Kamar</th>
</tr>
</thead>

<tbody>
<?php
$no=1;
$q=mysqli_query($conn,"
SELECT 
    u.nama,
    u.email,
    k.nomor_kamar
FROM mahasiswa_booking mb
JOIN users u ON mb.user_id=u.id_user
JOIN kamar k ON mb.id_kamar=k.id_kamar
");

while($m=mysqli_fetch_assoc($q)){
?>
<tr class="text-center">
<td><?= $no++ ?></td>
<td><?= $m['nama'] ?></td>
<td><?= $m['email'] ?></td>
<td><?= $m['nomor_kamar'] ?></td>
</tr>
<?php } ?>
</tbody>
</table>

<?php include 'footer.php'; ?>
