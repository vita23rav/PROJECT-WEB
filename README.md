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

## Tangkapan Layar##

**login**

Username: admin

Password: Admin123!

<img width="237" height="207" alt="login" src="https://github.com/user-attachments/assets/0e8a7f2f-1962-454e-b524-f8ea18160c3a" />



**Dashboard**

<img width="640" height="292" alt="dashboard" src="https://github.com/user-attachments/assets/93b8793f-9c6e-40b9-b080-088c54ddced2" />




**Data Karyawan**

<img width="619" height="251" alt="data karyawan" src="https://github.com/user-attachments/assets/83c0721a-a625-4a1c-bb93-ee40d32a0fca" />




**Jabatan**

<img width="622" height="224" alt="data jabatan" src="https://github.com/user-attachments/assets/1c3e6daf-b5cb-4ad5-a325-43247f37f4cd" />




**Penggajian**

<img width="620" height="143" alt="halaman penggajian" src="https://github.com/user-attachments/assets/a141d105-baf9-44af-97e6-42134db6eea5" />




**Grafik Penggajian**

<img width="290" height="254" alt="grafik penggajian" src="https://github.com/user-attachments/assets/15e2dfe8-58e5-4ae5-9196-1787e420dce4" />




**Laporan**

<img width="620" height="260" alt="laporan" src="https://github.com/user-attachments/assets/3ebda772-73ea-41fd-96a3-23a50b672639" />




**Slip Gaji**

<img width="206" height="260" alt="slip gaji" src="https://github.com/user-attachments/assets/f7fa7bbb-9fe4-460b-9e30-4f8922cac04f" />







