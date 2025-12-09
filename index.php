<?php
include 'koneksi.php';

$keyword = "";
$where = "";

if (isset($_GET['q']) && trim($_GET['q']) !== "") {
    $keyword = trim($_GET['q']);
    $param = "%{$keyword}%";

    $stmt = $koneksi->prepare("SELECT * FROM absensi_ukri WHERE nama_mahasiswa LIKE ? OR npm LIKE ? ORDER BY tanggal_absen DESC");
    $stmt->bind_param("ss", $param, $param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = mysqli_query($koneksi, "SELECT * FROM absensi_ukri ORDER BY tanggal_absen DESC");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Absensi Mahasiswa</title>
<style>
body {
    font-family: Arial;
    background: #E6DAF0;
    padding: 20px;
}
.card {
    background: white;
    border-radius: 12px;
    padding: 18px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
h2 {
    color: #7B3F8E;
    text-align:center;
}
.btn {
    background: #C8A2C8;
    padding: 8px 12px;
    border-radius: 8px;
    color: white;
    text-decoration: none;
}
.btn:hover { opacity: 0.9; }

input[type="text"] {
    padding: 7px;
    border: 1px solid #C8A2C8;
    border-radius: 6px;
    width: 250px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 16px;
}
th {
    background: #D8B4E2;
    color: #4B2D5F;
    padding: 10px;
}
td {
    padding: 10px;
    background: white;
    border-bottom: 1px solid #E6DAF0;
}
</style>
</head>
<body>

<div class="card">
<h2>ABSENSI MAHASISWA</h2>

<br>

<a href="tambah.php" class="btn">+ Tambah</a>
<br><br>

<form method="GET">
    <input type="text" name="q" placeholder="Cari nama atau NPM..." value="<?php echo $keyword; ?>">
    <button class="btn">Cari</button>
</form>

<table border="0">
<tr>
    <th>No</th>
    <th>NPM</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Status</th>
    <th>Foto</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $row['npm']; ?></td>
    <td><?php echo $row['nama_mahasiswa']; ?></td>
    <td><?php echo $row['kelas']; ?></td>
    <td><?php echo $row['status_kehadiran']; ?></td>
    <td>
        <?php 
        if ($row['bukti_foto'] != "") {
            echo "<img src='bukti/".$row['bukti_foto']."' width='70' style='border-radius:6px;'>";
        } else echo "-";
        ?>
    </td>
    <td><?php echo $row['tanggal_absen']; ?></td>
    <td>
        <a href="detail.php?id=<?php echo $row['id']; ?>">Detail</a> |
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</div>

</body>
</html>
