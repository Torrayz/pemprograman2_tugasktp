<?php
// config.php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "pengajuan_ktp";

$koneksi = mysqli_connect($host, $user, $pass, $dbname);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
