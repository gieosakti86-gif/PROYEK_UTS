<?php
include 'koneksi.php';

$id = $_GET['id'];

$sql = "DELETE FROM mahasiswa WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Data Dihapus</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <div class='container' style='text-align: center; padding: 60px 30px;'>
            <h1 style='color: #4CAF50; font-size: 3em; margin-bottom: 20px;'>✓ Berhasil!</h1>
            <p style='font-size: 1.2em; color: #666; margin-bottom: 30px;'>Data mahasiswa telah dihapus</p>
            <a href='index.php' class='btn-primary' style='font-size: 1.1em;'>← Kembali ke Daftar</a>
        </div>
    </body>
    </html>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>