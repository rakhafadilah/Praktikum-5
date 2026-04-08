<?php
session_start();
include 'koneksi.php';

if(isset($_POST['signin'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()){
        
        // CEK PASSWORD
        if($password == $row['password']){
            $_SESSION['email'] = $email;
            header("Location: daftarJalur.php");
        } else {
            echo "Password salah!";
        }

    } else {
        echo "Email tidak ditemukan!";
    }
}
?>