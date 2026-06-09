<?php
header("Content-Type: application/json");
include '../config/koneksi.php';

$input = json_decode(file_get_contents('php://input'), true);

$id_peminjam = $input['id_peminjam'] ?? '';

$query = mysqli_query($koneksi, "DELETE FROM peminjam WHERE id_peminjam='$id_peminjam'");

echo json_encode(["status" => "success", "message" => "Peminjam berhasil dihapus"]);
?>