<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📚 Daftar Mahasiswa</h1>
        <div class="btn-group">
            <a href="form.php" class="btn-primary">+ Tambah Mahasiswa</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIM</th>
                    <th>Nama Lengkap</th>
                    <th>Jurusan</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'koneksi.php';
                $sql = "SELECT * FROM mahasiswa ORDER BY id ASC";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["nim"] . "</td>";
                        echo "<td>" . $row["nama_lengkap"] . "</td>";
                        echo "<td>" . $row["jurusan"] . "</td>";
                        echo "<td><img src='uploads/" . $row["foto"] . "' alt='Foto' width='50'></td>";
                        echo "<td><a href='form.php?id=" . $row["id"] . "' class='btn-edit'>✏️ Edit</a> | <a href='delete.php?id=" . $row["id"] . "' class='btn-delete' onclick='return confirm(\"Apakah Anda yakin ingin menghapus?\")'>🗑️ Hapus</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align: center; padding: 40px;'>📭 Belum ada data mahasiswa</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
    <script src="script.js"></script>
</body>
</html>