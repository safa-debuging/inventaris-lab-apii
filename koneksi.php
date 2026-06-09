<?php
$host = "sql100.infinityfree.com"; 
$user = "if0_41603459";           
$pass = "iNnySfax"; 
$db   = "if0_41603459_inventaris_lab";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die(json_encode(["status" => "error", "message" => "Koneksi database gagal."]));
}
?>