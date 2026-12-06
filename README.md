# Sistem Informasi Penggajian Karyawan

## Deskripsi
Sistem Informasi Penggajian Karyawan merupakan aplikasi berbasis web yang dibuat menggunakan PHP dan MySQL untuk membantu mengelola data karyawan, jabatan, serta proses penggajian.

Aplikasi ini menyediakan dashboard untuk melihat ringkasan data karyawan dan total gaji, serta grafik pengeluaran gaji bulanan.

## Fitur Aplikasi
- Login dan logout administrator.
- Dashboard ringkasan jumlah karyawan.
- Informasi total pengeluaran gaji.
- Pengelolaan data karyawan (tambah, edit, hapus, dan lihat data).
- Pengelolaan data jabatan.
- Pengelolaan data penggajian.
- Laporan penggajian.
- Grafik pengeluaran gaji bulanan.
- Slip gaji dan ekspor laporan.

## Teknologi
- PHP
- MySQL / MariaDB
- HTML
- CSS
- JavaScript
- Chart.js
- XAMPP

## Database

Nama database: `db_penggajian`

Database memiliki 4 tabel utama:

| No. | Nama Tabel | Fungsi |
|---|---|---|
| 1 | admin | Menyimpan data administrator |
| 2 | jabatan | Menyimpan data jabatan dan gaji |
| 3 | karyawan | Menyimpan data karyawan |
| 4 | penggajian | Menyimpan data penggajian |

### Relasi Antar Tabel
- `karyawan.id_jabatan` terhubung dengan `jabatan.id_jabatan`.
- `penggajian.id_karyawan` terhubung dengan `karyawan.id_karyawan`.
- Tabel `admin` menyimpan data administrator.

### Data Database
| Tabel | Jumlah Data |
|---|---:|
| admin | 1 |
| jabatan | 10 |
| karyawan | 11 |
| penggajian | 5 |

## Cara Menjalankan Aplikasi

1. Install dan jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Salin folder proyek ke `C:\xampp\htdocs\penggajian`.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat database dengan nama `db_penggajian`.
6. Import file database SQL ke database tersebut.
7. Pastikan konfigurasi database pada `koneksi.php` sesuai.
8. Buka aplikasi melalui `http://localhost/penggajian`.

## Struktur Folder

```text
PROJECT-WEB/
├── assets/
├── jabatan/
├── karyawan/
├── penggajian/
├── buat_admin.php
├── dashboard.php
├── index.php
├── koneksi.php
├── login.php
├── logout.php
├── reset_admin.php
└── README.md
```

## Status Project

Sistem Informasi Penggajian Karyawan merupakan aplikasi berbasis web untuk pengelolaan data karyawan, jabatan, dan penggajian.
