<?php
header("Content-Type: application/json");
include '../config/koneksi.php';

$input = json_decode(file_get_contents('php://input'), true);

$id_peminjam   = $input['id_peminjam'] ?? '240103000';
$nama_peminjam = $input['nama_peminjam'] ?? 'Mahasiswa Lab';
$no_hp         = $input['no_hp'] ?? '0812345678';

$query = mysqli_query($koneksi, "INSERT INTO peminjam VALUES ('$id_peminjam', '$nama_peminjam', '$no_hp') ON DUPLICATE KEY UPDATE nama_peminjam='$nama_peminjam'");

echo json_encode(["status" => "success", "message" => "Data peminjam berhasil diproses"]);
?>