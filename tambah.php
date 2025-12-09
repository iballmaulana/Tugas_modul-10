<!DOCTYPE html>
<html>
<head>
<title>Tambah Absensi</title>
<style>
body { background:#E6DAF0; font-family:Arial; padding:20px; }

.card {
    background:white;
    padding:20px;
    width:500px;
    margin:auto;
    border-radius:14px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}
label { color:#7B3F8E; font-weight:bold; }

input, select, textarea {
    width:100%;
    padding:8px;
    margin-top:6px;
    margin-bottom:10px;
    border-radius:8px;
    border:1px solid #C8A2C8;
}

.btn {
    background:#C8A2C8;
    color:white;
    padding:10px;
    border-radius:8px;
    text-decoration:none;
    border:none;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="card">
<h2 style="color:#7B3F8E;">Tambah Absensi</h2>

<form method="POST" action="proses_tambah.php" enctype="multipart/form-data">
<label>Nama Mahasiswa</label>
<input type="text" name="nama_mahasiswa" required>

<label>NPM</label>
<input type="text" name="npm" required>

<label>Kelas</label>
<input type="text" name="kelas" required>

<label>Status Kehadiran</label>
<select name="status_kehadiran" required>
    <option value="Hadir">Hadir</option>
    <option value="Sakit">Sakit</option>
    <option value="Izin">Izin</option>
</select>

<label>Bukti Foto</label>
<input type="file" name="bukti_foto">

<label>Keterangan</label>
<textarea name="keterangan"></textarea>

<button type="submit" class="btn">Simpan</button>
<a href="index.php" class="btn">Kembali</a>

</form>
</div>

</body>
</html>
