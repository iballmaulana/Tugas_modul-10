<?php
include "koneksi.php";

$nama  = $_POST['nama_mahasiswa'];
$npm   = $_POST['npm'];
$kelas = $_POST['kelas'];
$status = $_POST['status_kehadiran'];
$ket = $_POST['keterangan'];

$foto = "";

if ($_FILES['bukti_foto']['error'] != 4) {
    $namaFile = time() . "_" . $_FILES['bukti_foto']['name'];
    move_uploaded_file($_FILES['bukti_foto']['tmp_name'], "bukti/" . $namaFile);
    $foto = $namaFile;
}

$stmt = $koneksi->prepare("INSERT INTO absensi_ukri (nama_mahasiswa, npm, kelas, status_kehadiran, bukti_foto, keterangan) VALUES (?,?,?,?,?,?)");
$stmt->bind_param("ssssss", $nama, $npm, $kelas, $status, $foto, $ket);
$stmt->execute();

header("Location: index.php");
?>
