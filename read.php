<?php
include "koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM jalur_sepeda");

while($data = mysqli_fetch_array($query)){
    echo "<tr>";
    echo "<td>".$data['id']."</td>";
    echo "<td>".$data['nama_jalur']."</td>";
    echo "<td>".$data['lokasi']."</td>";
    echo "<td>".$data['panjang']."</td>";

    echo "<td>";
    if($data['foto']){
        echo "<img src='uploads/".$data['foto']."' width='80'>";
    } else {
        echo "Tidak ada foto";
    }
    echo "</td>";

    echo "</tr>";
}
?>