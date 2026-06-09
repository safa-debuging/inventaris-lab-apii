<?php
header("Content-Type: application/json");
include '../config/koneksi.php';

$input = json_decode(file_get_contents('php://input'), true);

$id_peminjam   = $input['id_peminjam'] ?? '';
$nama_peminjam = $input['nama_peminjam'] ?? '';
$no_hp         = $input['no_hp'] ?? '';

$query = mysqli_query($koneksi, "UPDATE peminjam SET nama_peminjam='$nama_peminjam', no_hp='$no_hp' WHERE id_peminjam='$id_peminjam'");

echo json_encode(["status" => "success", "message" => "Data peminjam berhasil diubah"]);
?>