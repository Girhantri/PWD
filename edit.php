<?php
// Memanggil file koneksi.php
include_once("koneksi.php");

// Fungsi validasi sisi server
function validateInput($nama, $jenis_kelamin, $alamat, $tgl_lahir) {
    $errors = [];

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
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $tgl_lahir = $_POST['tgl_lahir'];

    // Validasi input
    $errors = validateInput($nama, $jenis_kelamin, $alamat, $tgl_lahir);

    if (empty($errors)) {
        // Syntax untuk mengupdate data user berdasarkan id
        $result = mysqli_query($con, "UPDATE mahasiswa SET nama='$nama',jenis_kelamin='$jenis_kelamin',alamat='$alamat',tgl_lahir='$tgl_lahir' WHERE id='$id' ");

        // Redirect ke index.php
        header("Location: index.php");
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
<?php
// Menampilkan data berdasarkan data yang kita pilih.

// Mengambil id dari url
$id = $_GET['id'];

// Syntax untuk mengambil data berdasarkan id
$result = mysqli_query($con, "SELECT * FROM mahasiswa WHERE id='$id'");
while ($user_data = mysqli_fetch_array($result)) {
    $nim = $user_data['nim'];
    $nama = $user_data['nama'];
    $jenis_kelamin = $user_data['jenis_kelamin'];
    $alamat = $user_data['alamat'];
    $tgl_lahir = $user_data['tgl_lahir'];
}
?>
<html>

<head>
    <title>Edit Data Mahasiswa</title>
</head>

<body>
    <a href="index.php">Home</a>
    <br /><br />
    <form name="update_mahasiswa" method="post" action="edit.php" onsubmit="return validateForm()">
        <table border="0">
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" id="nama" value="<?php echo $nama; ?>"></td>
            </tr>
            <tr>
                <td>Gender</td>
                <td><input type="text" name="jenis_kelamin" id="jenis_kelamin" maxlength="1" value="<?php echo $jenis_kelamin; ?>"></td>
            </tr>
            <tr>
                <td>alamat</td>
                <td><input type="text" name="alamat" id="alamat" value="<?php echo $alamat; ?>"></td>
            </tr>
            <tr>
                <td>Tgl Lahir</td>
                <td><input type="date" name="tgl_lahir" id="tgl_lahir" value="<?php echo $tgl_lahir; ?>"></td>
            </tr>
            <tr>
                <td><input type="hidden" name="id" value="<?php echo $id; ?>"></td>
                <td><input type="submit" name="update" value="Update"></td>
            </tr>
        </table>
    </form>

    <script>
        function validateForm() {
            var nama = document.getElementById('nama').value;
            var jenis_kelamin = document.getElementById('jenis_kelamin').value.toUpperCase();
            var alamat = document.getElementById('alamat').value;
            var tgl_lahir = document.getElementById('tgl_lahir').value;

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