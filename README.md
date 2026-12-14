# Aplikasi Data Mahasiswa

Aplikasi Data Mahasiswa merupakan aplikasi berbasis web yang dibuat untuk mengelola data mahasiswa secara sederhana. Aplikasi ini dikembangkan menggunakan PHP Native dan MySQL.

## Fitur Aplikasi

- Login admin.
- Menampilkan daftar mahasiswa.
- Menambahkan data mahasiswa.
- Mengedit data mahasiswa.
- Menghapus data mahasiswa.
- Mencari mahasiswa berdasarkan NIM atau nama.
- Memfilter data berdasarkan angkatan.
- Notifikasi berhasil atau gagal.

## Teknologi yang Digunakan

- HTML5
- CSS3
- PHP Native
- MySQL
- XAMPP
- Visual Studio Code

## Struktur Folder

```text
data_mahasiswa/
├── dashboard.php
├── koneksi.php
├── login.php
├── proses_login.php
├── logout.php
├── style.css
└── README.md
```

## Persyaratan

- XAMPP
- PHP
- MySQL
- Web browser

## Cara Instalasi dan Menjalankan

1. Clone repository ini atau unduh sebagai ZIP.
2. Pindahkan folder proyek ke direktori `htdocs` pada XAMPP.
3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
4. Buka phpMyAdmin.
5. Buat database dengan nama `db_mahasiswa`.
6. Buat tabel `mahasiswa` menggunakan SQL berikut:

```sql
CREATE TABLE mahasiswa (
    nim VARCHAR(20) NOT NULL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    angkatan YEAR NOT NULL
);
```

7. Sesuaikan konfigurasi database pada `koneksi.php` jika diperlukan.
8. Buka aplikasi melalui browser:

```text
http://localhost/data_mahasiswa/login.php
```

## Akun Login Demo

- Username: `admin`
- Password: `admin444`

## Tujuan Proyek

Proyek ini dibuat sebagai bagian dari pembelajaran pemrograman web untuk menerapkan konsep CRUD (Create, Read, Update, Delete), koneksi database MySQL, dan pengelolaan data menggunakan PHP Native.

## Pengembang

**Grignton Arsi Samurai Nambut - 20901022600045**

Program Studi Informatika

Universitas 17 Agustus 1945 Surabaya
