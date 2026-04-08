<?php
include "koneksi.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM jalur_sepeda WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: daftarJalur.php");
} else {
    echo "ID tidak ditemukan!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hapus Data BikePath</title>
</head>
<body>

<h2>Hapus Data Jalur Sepeda</h2>

<form action="delete.php" method="GET">
    <label>Masukkan ID yang ingin dihapus:</label><br>
    <input type="number" name="id" required><br><br>

    <button type="submit">Hapus</button>
</form>

<br>
<a href="daftarJalur.php">Kembali</a>

</body>
</html>