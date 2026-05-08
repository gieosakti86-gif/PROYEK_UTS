<?php
include 'koneksi.php';

$id = $_POST['id'];
$nim = $_POST['nim'];
$nama_lengkap = $_POST['nama_lengkap'];
$jurusan = $_POST['jurusan'];

$target_dir = "uploads/";
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
$new_filename = '';

// Check if image file is a actual image or fake image
if(isset($_FILES["foto"]) && $_FILES["foto"]["size"] > 0) {
    $check = getimagesize($_FILES["foto"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        echo "File is not an image.";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["foto"]["size"] > 2000000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        echo "Sorry, only JPG, JPEG, PNG files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        $new_filename = time() . "_" . uniqid() . "." . $imageFileType;
        $target_file = $target_dir . $new_filename;
        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            echo "Sorry, there was an error uploading your file.";
            $uploadOk = 0;
        }
    }
}

// Check if record exists
$checkSql = "SELECT id FROM mahasiswa WHERE id='$id'";
$checkResult = $conn->query($checkSql);

if ($checkResult->num_rows > 0) {
    // Update
    if ($new_filename) {
        $sql = "UPDATE mahasiswa SET nim='$nim', nama_lengkap='$nama_lengkap', jurusan='$jurusan', foto='$new_filename' WHERE id=$id";
    } else {
        $sql = "UPDATE mahasiswa SET nim='$nim', nama_lengkap='$nama_lengkap', jurusan='$jurusan' WHERE id=$id";
    }
} else {
    // Insert - check if ID already exists
    $checkIdSql = "SELECT id FROM mahasiswa WHERE id='$id'";
    $checkIdResult = $conn->query($checkIdSql);
    if ($checkIdResult->num_rows > 0) {
        echo "ID sudah ada, gunakan ID yang berbeda.";
        exit;
    }
    
    if ($new_filename) {
        $sql = "INSERT INTO mahasiswa (id, nim, nama_lengkap, jurusan, foto) VALUES ('$id', '$nim', '$nama_lengkap', '$jurusan', '$new_filename')";
    } else {
        echo "Foto diperlukan untuk data baru.";
        exit;
    }
}

if ($conn->query($sql) === TRUE) {
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Data Tersimpan</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <div class='container' style='text-align: center; padding: 60px 30px;'>
            <h1 style='color: #4CAF50; font-size: 3em; margin-bottom: 20px;'>✓ Berhasil!</h1>
            <p style='font-size: 1.2em; color: #666; margin-bottom: 30px;'>Data mahasiswa telah disimpan dengan sukses</p>
            <a href='index.php' class='btn-primary' style='font-size: 1.1em;'>← Kembali ke Daftar</a>
        </div>
    </body>
    </html>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>