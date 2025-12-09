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
<title>Edit Absensi</title>
<style>
body { background:#E6DAF0; font-family:Arial; padding:20px; }
.card {
    background:white;
    padding:20px;
    width:500px;
    margin:auto;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}
label { color:#7B3F8E; }
input, select, textarea {
    width:100%; padding:8px;
    border:1px solid #C8A2C8; border-radius:6px;
}
.btn {
    background:#C8A2C8; padding:10px; color:white;
    border-radius:6px; border:none; cursor:pointer;
}
</style>
</head>
<body>

<div class="card">
<h2 style="color:#7B3F8E;">Edit Absensi</h2>

<form method="POST" action="proses_edit.php" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<label>Nama</label>
<input type="text" name="nama_mahasiswa" value="<?php echo $row['nama_mahasiswa']; ?>">

<label>NPM</label>
<input type="text" name="npm" value="<?php echo $row['npm']; ?>">

<label>Kelas</label>
<input type="text" name="kelas" value="<?php echo $row['kelas']; ?>">

<label>Status</label>
<select name="status_kehadiran">
    <option <?php if($row['status_kehadiran']=='Hadir') echo "selected"; ?>>Hadir</option>
    <option <?php if($row['status_kehadiran']=='Sakit') echo "selected"; ?>>Sakit</option>
    <option <?php if($row['status_kehadiran']=='Izin') echo "selected"; ?>>Izin</option>
</select>

<label>Ganti Foto</label>
<input type="file" name="bukti_foto">

<label>Keterangan</label>
<textarea name="keterangan"><?php echo $row['keterangan']; ?></textarea>

<br><br>
<button class="btn">Update</button>
<a href="index.php" class="btn">Kembali</a>

</form>
</div>

</body>
</html>
