<?php
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama_mahasiswa'];
$npm = $_POST['npm'];
$kelas = $_POST['kelas'];
$status = $_POST['status_kehadiran'];
$ket = $_POST['keterangan'];

$fotoBaru = null;

if ($_FILES['bukti_foto']['error'] != 4) {
    $namaFile = time() . "_" . $_FILES['bukti_foto']['name'];
    move_uploaded_file($_FILES['bukti_foto']['tmp_name'], "bukti/" . $namaFile);
    $fotoBaru = $namaFile;
}

if ($fotoBaru) {
    $stmt = $koneksi->prepare("UPDATE absensi_ukri 
        SET nama_mahasiswa=?, npm=?, kelas=?, status_kehadiran=?, bukti_foto=?, keterangan=?
        WHERE id=?");
    $stmt->bind_param("ssssssi", $nama, $npm, $kelas, $status, $fotoBaru, $ket, $id);

} else {
    $stmt = $koneksi->prepare("UPDATE absensi_ukri 
        SET nama_mahasiswa=?, npm=?, kelas=?, status_kehadiran=?, keterangan=?
        WHERE id=?");
    $stmt->bind_param("sssssi", $nama, $npm, $kelas, $status, $ket, $id);
}

$stmt->execute();
header("Location: index.php");
?>
