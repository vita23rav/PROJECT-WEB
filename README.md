# Kasir Minimarket

Aplikasi kasir minimarket sederhana berbasis PHP, HTML, CSS, Bootstrap, dan MySQL/MariaDB. Aplikasi ini digunakan untuk menampilkan data barang, menambahkan barang, serta melakukan simulasi transaksi penjualan.

## Fitur Aplikasi

- Menampilkan daftar barang beserta kode, nama, harga, dan stok.
- Menambahkan data barang baru.
- Memvalidasi input kode, nama, harga, dan stok barang.
- Menampilkan pilihan barang untuk transaksi.
- Menambahkan barang ke keranjang belanja.
- Menambah dan mengurangi jumlah barang dalam keranjang.
- Menghitung subtotal dan total belanja.
- Menginput uang pembayaran.
- Menghitung dan menampilkan kembalian.
- Menyimpan keranjang sementara menggunakan PHP Session.

## Teknologi yang Digunakan

- PHP
- MySQL/MariaDB
- HTML
- CSS
- Bootstrap 5.3
- Font Awesome 6.4
- PDO (PHP Data Objects)
- XAMPP

## Struktur Proyek

```text
kasir_minimarket/
├── index.php
├── tambah_barang.php
├── transaksi.php
├── koneksi.php
├── database.sql
└── README.md
```

## Struktur Database

Nama database: `db_minimarket`

Database memiliki tiga tabel:

### 1. barang
- `id_barang`
- `kode_barang`
- `nama_barang`
- `harga`
- `stok`

### 2. penjualan
- `id_penjualan`
- `tanggal`
- `total`
- `bayar`
- `kembalian`

### 3. detail_penjualan
- `id_detail`
- `id_penjualan`
- `id_barang`
- `jumlah`
- `harga`
- `subtotal`

## Persyaratan

- XAMPP
- Apache
- MySQL/MariaDB
- Web browser

## Instalasi

1. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
2. Letakkan folder `kasir_minimarket` di direktori `htdocs`.
3. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
4. Pilih menu Import.
5. Pilih file `database.sql`.
6. Jalankan proses import database.

## Konfigurasi Database

Konfigurasi database terdapat pada file `koneksi.php`.

```php
$host = "localhost";
$port = "3306";
$user = "root";
$password = "";
$database = "db_minimarket";
```

Sesuaikan konfigurasi apabila pengaturan MySQL/MariaDB berbeda.

## Menjalankan Aplikasi

Buka browser dan akses:

`http://localhost/kasir_minimarket/`

Halaman utama menampilkan daftar barang yang tersedia.

Pengguna dapat memilih:
- **Tambah Barang** untuk menambahkan data barang.
- **Menu Kasir / Transaksi** untuk melakukan simulasi transaksi.

## Cara Menggunakan

### Menambah Barang

1. Buka halaman utama.
2. Klik Tambah Barang.
3. Masukkan kode barang.
4. Masukkan nama barang.
5. Masukkan harga dan stok.
6. Klik Simpan Barang.

### Simulasi Transaksi

1. Buka Menu Kasir / Transaksi.
2. Pilih barang yang ingin dimasukkan ke keranjang.
3. Klik Tambah.
4. Gunakan tombol (+) atau (-) untuk mengubah jumlah barang.
5. Periksa total belanja.
6. Masukkan uang pembayaran.
7. Lihat jumlah kembalian yang ditampilkan.

**Catatan:** Fitur transaksi pada versi ini masih berupa simulasi keranjang dan perhitungan pembayaran. Proses penyimpanan transaksi, pengurangan stok otomatis, dan pencetakan struk belum diimplementasikan.

## Status Project

Project Kasir Minimarket merupakan aplikasi sederhana untuk pengelolaan data barang dan simulasi transaksi penjualan berbasis web.

## Tangkapan layar

**Dashboard**

<img width="416" height="259" alt="dashboard" src="https://github.com/user-attachments/assets/79da93ee-6635-448f-80d0-f5aae6b88a06" />

**Tambah Barang**

<img width="269" height="266" alt="tambah_barang" src="https://github.com/user-attachments/assets/e594de64-c378-4dfe-b7f8-4c893961eae7" />

**Transaksi Kasir**

<img width="335" height="263" alt="transaksi_kasir" src="https://github.com/user-attachments/assets/a1fe0bf8-6e52-43ea-a8fc-89ef5980bd9b" />












