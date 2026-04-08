<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_jalur'];
    $lokasi = $_POST['lokasi'];
    $panjang = $_POST['panjang'];

    // upload file
    $namaFile = $_FILES['foto']['name'];
    $tmpFile  = $_FILES['foto']['tmp_name'];

    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
    $namaFile = $_FILES['foto']['name'];
    $tmpFile  = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmpFile, "uploads/".$namaFile);
    } else {
    $namaFile = null;
    }

    // simpan ke database
    $sql = "INSERT INTO jalur_sepeda (nama_jalur, lokasi, panjang, foto) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $nama, $lokasi, $panjang, $namaFile);
    $stmt->execute();

    header("Location: daftarJalur.php");
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data BikePath</title>
</head>
<body>
    <h2>Tambah Jalur Sepeda</h2>

    <form action="tambah.php" method="POST" enctype="multipart/form-data">
        <label>Nama Jalur:</label><br>
        <input type="text" name="nama_jalur" required><br><br>

        <label>Lokasi:</label><br>
        <input type="text" name="lokasi" required><br><br>

        <label>Panjang (km):</label><br>
        <input type="number" name="panjang" required><br><br>

        <label>Foto:</label><br>
        <input type="file" name="foto" accept="image/*" required><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <br>
    <a href="daftarJalur.php">Kembali</a>
</body>
</html>