<?php
// Memanggil koneksi
include_once("koneksi.php");

// Mengecek apakah parameter id ada
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk menghapus data
    $result = mysqli_query($con, "DELETE FROM mahasiswa WHERE id='$id'");

    // Setelah hapus, kembali ke halaman utama
    header("Location: index.php");
} else {
    echo "ID tidak ditemukan.";
}
?>
