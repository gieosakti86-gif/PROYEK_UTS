<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($_GET['id']) ? '✏️ Edit Mahasiswa' : '➕ Tambah Mahasiswa'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1><?php echo isset($_GET['id']) ? '✏️ Edit Mahasiswa' : '➕ Tambah Mahasiswa'; ?></h1>
        <form id="mahasiswaForm" action="process.php" method="post" enctype="multipart/form-data">
            <label for="id">ID:</label>
            <input type="number" id="id" name="id" required <?php echo isset($_GET['id']) ? 'readonly' : ''; ?>>
            <label for="nim">NIM:</label>
            <input type="text" id="nim" name="nim" required>
            <label for="nama_lengkap">Nama Lengkap:</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required>
            <label for="jurusan">Jurusan:</label>
            <input type="text" id="jurusan" name="jurusan" required>
            <label for="foto">Foto:</label>
            <input type="file" id="foto" name="foto" accept="image/*">
            <?php
            if (isset($_GET['id'])) {
                include 'koneksi.php';
                $id = $_GET['id'];
                $sql = "SELECT foto FROM mahasiswa WHERE id=$id";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    if ($row['foto']) {
                        echo "<div style='margin-bottom: 20px;'>";
                        echo "<p style='color: #666; margin-bottom: 10px;'>📷 Foto Saat Ini:</p>";
                        echo "<img src='uploads/" . $row['foto'] . "' alt='Foto Lama' style='border-radius: 8px; max-width: 150px; border: 2px solid #ddd;'><br>";
                        echo "</div>";
                    }
                }
                $conn->close();
            }
            ?>
            <button type="submit" class="btn-primary" style="width: 100%;"><?php echo isset($_GET['id']) ? '💾 Update' : '✅ Tambah'; ?></button>
        </form>
        <div class="btn-group">
            <a href="index.php" class="btn-back">← Kembali ke Daftar</a>
        </div>
    </div>
    <script src="script.js"></script>
    <script>
        <?php
        if (isset($_GET['id'])) {
            include 'koneksi.php';
            $id = $_GET['id'];
            $sql = "SELECT * FROM mahasiswa WHERE id=$id";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                echo "document.getElementById('id').value = '" . $row['id'] . "';";
                echo "document.getElementById('nim').value = '" . $row['nim'] . "';";
                echo "document.getElementById('nama_lengkap').value = '" . $row['nama_lengkap'] . "';";
                echo "document.getElementById('jurusan').value = '" . $row['jurusan'] . "';";
            }
            $conn->close();
        }
        ?>
    </script>
</body>
</html>