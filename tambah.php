<?php
// Memanggil file koneksi.php
include_once("koneksi.php");

// Fungsi validasi sisi server
function validateInput($nim, $nama, $jenis_kelamin, $alamat, $tgl_lahir) {
    $errors = [];

    // Cek NIM: harus angka, 10 digit
    if (empty($nim) || !is_numeric($nim) || strlen($nim) != 10) {
        $errors[] = "NIM harus berupa angka dengan panjang 10 digit.";
    }

    // Cek Nama: tidak kosong, hanya huruf dan spasi
    if (empty($nama) || !preg_match("/^[a-zA-Z\s]+$/", $nama)) {
        $errors[] = "Nama hanya boleh berisi huruf dan spasi.";
    }

    // Cek Jenis Kelamin: hanya 'L' atau 'P'
    if (empty($jenis_kelamin) || !in_array(strtoupper($jenis_kelamin), ['L', 'P'])) {
        $errors[] = "Jenis Kelamin harus 'L' atau 'P'.";
    }

    // Cek Alamat: tidak kosong
    if (empty($alamat)) {
        $errors[] = "Alamat tidak boleh kosong.";
    }

    // Cek Tgl Lahir: tidak kosong, tidak di masa depan
    if (empty($tgl_lahir)) {
        $errors[] = "Tanggal Lahir tidak boleh kosong.";
    } else {
        $birthDate = strtotime($tgl_lahir);
        $currentDate = strtotime(date('Y-m-d'));
        if ($birthDate > $currentDate) {
            $errors[] = "Tanggal Lahir tidak boleh di masa depan.";
        }
    }

    return $errors;
}

// Perkondisian untuk mengecek apakah tombol submit sudah ditekan.
if (isset($_POST['Submit'])) {
    // Variable untuk menampung data $_POST yang dikirimkan melalui form.
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $tgl_lahir = $_POST['tgl_lahir'];

    // Validasi input
    $errors = validateInput($nim, $nama, $jenis_kelamin, $alamat, $tgl_lahir);

    if (empty($errors)) {
        // Syntax untuk menambahkan data ke table mahasiswa
        $result = mysqli_query($con, "INSERT INTO mahasiswa(nim,nama,jenis_kelamin,alamat,tgl_lahir) VALUES('$nim','$nama','$jenis_kelamin','$alamat','$tgl_lahir')");

        // Menampilkan pesan jika data berhasil disimpan.
        echo "Data berhasil disimpan. <a href='index.php'>View Users</a>";
        exit();
    } else {
        // Tampilkan error
        echo "<div style='color: red;'>";
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
        echo "</div>";
    }
}
?>
<html>

<head>
    <title>Tambah data mahasiswa</title>
</head>

<body>
    <a href="index.php">Go to Home</a>
    <br /><br />
    <form action="tambah.php" method="post" name="form1" onsubmit="return validateForm()">
        <table width="25%" border="0">
            <tr>
                <td>NIM</td>
                <td><input type="number" name="nim" id="nim"></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" id="nama"></td>
            </tr>
            <tr>
                <td>Jenis Kelamin (L/P)</td>
                <td><input type="text" name="jenis_kelamin" id="jenis_kelamin" maxlength="1"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" id="alamat"></td>
            </tr>
            <tr>
                <td>Tgl Lahir</td>
                <td><input type="date" name="tgl_lahir" id="tgl_lahir"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="Submit" value="Tambah"></td>
            </tr>
        </table>
    </form>

    <script>
        function validateForm() {
            var nim = document.getElementById('nim').value;
            var nama = document.getElementById('nama').value;
            var jenis_kelamin = document.getElementById('jenis_kelamin').value.toUpperCase();
            var alamat = document.getElementById('alamat').value;
            var tgl_lahir = document.getElementById('tgl_lahir').value;

            if (nim == "" || !/^\d{10}$/.test(nim)) {
                alert("NIM harus berupa angka dengan panjang 10 digit.");
                return false;
            }

            if (nama == "" || !/^[a-zA-Z\s]+$/.test(nama)) {
                alert("Nama hanya boleh berisi huruf dan spasi.");
                return false;
            }

            if (jenis_kelamin == "" || (jenis_kelamin != 'L' && jenis_kelamin != 'P')) {
                alert("Jenis Kelamin harus 'L' atau 'P'.");
                return false;
            }

            if (alamat == "") {
                alert("Alamat tidak boleh kosong.");
                return false;
            }

            if (tgl_lahir == "") {
                alert("Tanggal Lahir tidak boleh kosong.");
                return false;
            }

            var birthDate = new Date(tgl_lahir);
            var currentDate = new Date();
            if (birthDate > currentDate) {
                alert("Tanggal Lahir tidak boleh di masa depan.");
                return false;
            }

            return true;
        }
    </script>
</body>

</html>