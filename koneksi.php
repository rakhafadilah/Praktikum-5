<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "bikepath";

$conn = new mysqli("localhost", "root", "", "bikepath");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}