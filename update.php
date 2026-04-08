<?php
include 'koneksi.php';

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $nama = $_POST['nama_jalur'];
    $lokasi = $_POST['lokasi'];
    $panjang = $_POST['panjang'];

    // upload file
    $namaFile = $_FILES['foto']['name'];
    $tmpFile  = $_FILES['foto']['tmp_name'];

    if($namaFile){
        move_uploaded_file($tmpFile, "uploads/".$namaFile);

        // update + foto
        $sql = "UPDATE jalur_sepeda SET nama_jalur=?, lokasi=?, panjang=?, foto=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisi", $nama, $lokasi, $panjang, $namaFile, $id);
    } else {
        // update tanpa ubah foto
        $sql = "UPDATE jalur_sepeda SET nama_jalur=?, lokasi=?, panjang=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssii", $nama, $lokasi, $panjang, $id);
    }

    if($stmt->execute()){
        header("Location: daftarJalur.php");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Update Data BikePath</title>
</head>
<body>

<h2>Update Jalur Sepeda</h2>

<form action="update.php" method="POST">

    <p>ID Jalur</p>
    <input type="number" name="id" required>

    <p>Nama Jalur Baru</p>
    <input type="text" name="nama_jalur" required>

    <p>Lokasi Baru</p>
    <input type="text" name="lokasi" required>

    <p>Panjang Baru (km)</p>
    <input type="number" name="panjang" required>

    <p>Foto Baru:</p>
    <input type="file" name="foto" accept="image/*"><br><br>
    <br><br>

    <button type="submit">Update</button>

</form>

</body>
</html>