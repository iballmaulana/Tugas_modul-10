<?php
include "koneksi.php";

$id = $_GET['id'];

$stmt = $koneksi->prepare("DELETE FROM absensi_ukri WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: index.php");
?>
