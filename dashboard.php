 <?php include 'header.php'; include 'sidebar.php'; ?>

<?php
$total   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM kamar"))['t'];
$kosong  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM kamar WHERE status='Kosong'"))['t'];
$terisi  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM kamar WHERE status='Terisi'"))['t'];
$booking = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM booking WHERE status='Pending'"))['t'];
?>

<h3>Dashboard</h3>

<div class="row mt-4">
<?php
$data=[
["Total Kamar",$total,"primary"],
["Kamar Kosong",$kosong,"success"],
["Kamar Terisi",$terisi,"danger"],
["Booking Baru",$booking,"warning"]
];
foreach($data as $d){
?>
<div class="col-md-3">
    <div class="card shadow text-center p-3 rounded-4">
        <h6><?= $d[0] ?></h6>
        <h2 class="text-<?= $d[2] ?>"><?= $d[1] ?></h2>
    </div>
</div>
<?php } ?>
</div>

<?php include 'footer.php'; ?>
