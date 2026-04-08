<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Jalur Sepeda</title>
</head>
<body>

<h2>Data Jalur Sepeda</h2>

<!-- TABEL DATA -->
<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Jalur</th>
            <th>Lokasi</th>
            <th>Panjang (km)</th>
            <th>Foto</th>
        </tr>
    </thead>
    <tbody>
        <?php include 'read.php'; ?>
    </tbody>
</table>

<br>

<!-- TOMBOL AKSI -->
<button onclick="location.href='tambah.php'">Tambah</button>
<button onclick="location.href='update.php'">Update</button>
<button onclick="location.href='delete.php'">Delete</button>
<button onclick="location.href='form.php'">Upload File</button>
</body>
</html>