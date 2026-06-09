<?php
header("Content-Type: application/json");
include '../config/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM peminjam");
$data = mysqli_fetch_all($query, MYSQLI_ASSOC);

echo json_encode($data);
?>