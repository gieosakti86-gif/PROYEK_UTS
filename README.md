# 📚 Aplikasi CRUD Data Mahasiswa

Aplikasi web CRUD sederhana menggunakan HTML, CSS, JavaScript, PHP, dan MySQL.

## 🎯 Fitur

- ✅ **Create**: Tambah data mahasiswa dengan upload foto
- ✅ **Read**: Tampilkan daftar semua mahasiswa
- ✅ **Update**: Edit data mahasiswa yang sudah ada
- ✅ **Delete**: Hapus data mahasiswa dengan konfirmasi
- ✅ **Validasi**: JavaScript + Server-side validation
- ✅ **Design**: Modern, responsive, dan user-friendly

## 📋 Data Mahasiswa

| Field | Tipe |
|-------|------|
| ID | Integer (Primary Key) |
| NIM | String |
| Nama Lengkap | String |
| Jurusan | String |
| Foto | File Image (JPG/PNG, max 2MB) |

## 🚀 Setup

### 1. Buat Database
```bash
mysql -u root -e "CREATE DATABASE mahasiswa_db;"
mysql -u root -D mahasiswa_db -e "CREATE TABLE mahasiswa (
  id INT PRIMARY KEY,
  nim VARCHAR(20) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL,
  jurusan VARCHAR(50) NOT NULL,
  foto VARCHAR(255)
);"
```

### 2. Copy ke Web Server
```
C:\laragon\www\Tugas_UTS\
```

### 3. Akses Aplikasi
```
http://localhost/Tugas_UTS/index.php
```

## 📁 File Struktur

```
Tugas_UTS/
├── index.php       # Daftar mahasiswa
├── form.php        # Form tambah/edit
├── process.php     # Proses simpan
├── delete.php      # Proses hapus
├── koneksi.php     # Database connection
├── style.css       # Styling
├── script.js       # Validasi JavaScript
├── uploads/        # Folder poto (wajib ada)
└── README.md       # File ini
```

## 💻 Cara Pakai

**Tambah Data**: Klik "Tambah Mahasiswa" → Isi form → Upload foto → Submit

**Edit Data**: Klik "Edit" → Ubah data → Upload foto baru (optional) → Update

**Hapus Data**: Klik "Hapus" → Konfirmasi → Hapus

## 🔧 Tech Stack

- Frontend: HTML5, CSS3, JavaScript
- Backend: PHP 7.0+
- Database: MySQL 5.7+
- Server: Apache (Laragon)

## ⚠️ Catatan

- Folder `uploads/` harus writable
- ID bersifat unique, tidak bisa duplikat
- Foto JPG/PNG, max 2MB
- Untuk production, tambah security measures (SQL injection prevention, XSS protection, dll)

---

**Status**: ✅ Selesai | **Tanggal**: Mei 2026
