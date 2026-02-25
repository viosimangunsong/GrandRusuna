 <?php include 'header.php'; include 'sidebar.php'; ?>

<h3>Data Kamar</h3>
<table class="table table-bordered mt-3">
<tr>
<th>No</th><th>Nomor</th><th>Lantai</th>
<th>Kapasitas</th><th>Harga</th><th>Status</th><th>Aksi</th>
</tr>

<?php
$no=1;
$q=mysqli_query($conn,"SELECT * FROM kamar");
while($k=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $k['nomor_kamar'] ?></td>
<td><?= $k['lantai'] ?></td>
<td><?= $k['kapasitas'] ?></td>
<td><?= $k['harga'] ?></td>
<td>
<span class="badge <?= $k['status']=='Kosong'?'bg-success':'bg-danger' ?>">
<?= $k['status'] ?>
</span>
</td>
<td>
<a href="kamar_edit.php?id=<?= $k['id_kamar'] ?>" class="btn btn-warning btn-sm">Edit</a>
</td>
</tr>
<?php } ?>
</table>

<?php include 'footer.php'; ?>
