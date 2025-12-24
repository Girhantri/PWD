<?php
$host = "localhost";
$user = "root";           
$pass = "root";               
$db   = "db_mahasiswa";

$con = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
    exit();
}
?>