<?php
include "koneksi.php";

$id = $_GET['id'];
$stmt = $koneksi->prepare("SELECT * FROM absensi_ukri WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Detail Absensi</title>
<style>
body { background:#E6DAF0; font-family:Arial; padding:20px; }
.card {
    background:white; width:450px; padding:20px; margin:auto;
    border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1);
}
h2 { color:#7B3F8E; text-align:center; }
.label { font-weight:bold; color:#5B2E6E; }
.btn {
    background:#C8A2C8; padding:10px; color:white;
    border-radius:8px; text-decoration:none;
}
</style>
</head>
<body>

<div class="card">
<h2>Detail Absensi</h2>

<p class="label">Nama:</p> <?php echo $row['nama_mahasiswa']; ?><br><br>
<p class="label">NPM:</p> <?php echo $row['npm']; ?><br><br>
<p class="label">Kelas:</p> <?php echo $row['kelas']; ?><br><br>
<p class="label">Status:</p> <?php echo $row['status_kehadiran']; ?><br><br>

<p class="label">Bukti Foto:</p>
<?php 
if ($row['bukti_foto'] != "") {
    echo "<img src='bukti/".$row['bukti_foto']."' width='200' style='border-radius:10px;'>";
} else echo "Tidak ada foto";
?>

<br><br>
<p class="label">Keterangan :</p>
<?php echo $row['keterangan']; ?><br><br>

<a href="index.php" class="btn">Kembali</a>
</div>

</body>
</html>
