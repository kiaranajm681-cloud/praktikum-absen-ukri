<?php
$host = "localhost";
$user = "root"; 
$db   = "db_absensi";
$pass = "";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if(!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
