<?php
$uploadDir = 'uploads/';

// cek request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['fileToUpload'])) {

    $fileName = $_FILES["fileToUpload"]["name"];
    $tmpName  = $_FILES["fileToUpload"]["tmp_name"];
    $imageFileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowedTypes = ['jpg', 'jpeg', 'png'];

    // cek apakah file gambar
    $check = getimagesize($tmpName);

    if ($check !== false && in_array($imageFileType, $allowedTypes)) {

        // ambil semua file di folder uploads
        $files = glob($uploadDir . "*.*");
        $highestNumber = 0;

        foreach ($files as $file) {
            $filename = pathinfo($file, PATHINFO_FILENAME);

            if (is_numeric($filename) && $filename > $highestNumber) {
                $highestNumber = $filename; 
            }
        }

        // buat nama file baru
        $newFileName = ($highestNumber + 1) . "." . $imageFileType;
        $targetFile = $uploadDir . $newFileName;

        // upload file
        if (move_uploaded_file($tmpName, $targetFile)) {
            echo "File berhasil diupload sebagai " . $newFileName;
        } else {
            echo "Error saat upload file.";
        }

    } else {
        echo "File bukan gambar / format tidak diizinkan.";
    }
}
?>