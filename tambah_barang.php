<?php
require 'koneksi.php';

$pesan = "";
$jenis_pesan = "";

$kode = "";
$nama = "";
$harga = "";
$stok = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode']);
    $nama = trim($_POST['nama']);
    $harga = filter_var($_POST['harga'], FILTER_VALIDATE_INT);
    $stok = filter_var($_POST['stok'], FILTER_VALIDATE_INT);

    if (
        $kode === '' || $nama === '' ||
        $harga === false || $harga < 0 ||
        $stok === false || $stok < 0
    ) {
        $pesan = "Data barang tidak valid.";
        $jenis_pesan = "danger";
    } else {
        try {
            $sql = "INSERT INTO barang
                    (kode_barang, nama_barang, harga, stok)
                    VALUES (?, ?, ?, ?)";

            $stmt = $koneksi->prepare($sql);
            $stmt->execute([$kode, $nama, $harga, $stok]);

            $pesan = "Barang berhasil disimpan.";
            $jenis_pesan = "success";

            $kode = "";
            $nama = "";
            $harga = "";
            $stok = "";

        } catch (PDOException $e) {
            $pesan = "Gagal menyimpan. Periksa kode barang.";
            $jenis_pesan = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Barang - Minimarket POS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .navbar-custom {
            background: #172554;
        }

        .form-card {
            max-width: 600px;
            margin: 55px auto;
            border: none;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .form-header {
            background: #1d4ed8;
            color: white;
            padding: 25px;
            border-radius: 18px 18px 0 0;
        }

        .form-body {
            padding: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
        }

        .form-control {
            padding: 12px;
            border-radius: 9px;
        }

        .btn-simpan {
            background: #1d4ed8;
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-simpan:hover {
            background: #1e40af;
            color: white;
        }

        .btn-kembali {
            border-radius: 9px;
            padding: 12px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-custom py-3">
    <div class="container">
        <span class="navbar-brand text-white fw-bold">
            <i class="fa-solid fa-store me-2"></i>
            MINIMARKET POS
        </span>
    </div>
</nav>

<div class="container">

    <div class="card form-card">

        <div class="form-header">
            <h4 class="fw-bold mb-1">
                <i class="fa-solid fa-box-open me-2"></i>
                Tambah Barang
            </h4>
            <p class="mb-0 text-white-50">
                Masukkan informasi barang baru
            </p>
        </div>

        <div class="form-body">

            <?php if ($pesan !== ""): ?>
                <div class="alert alert-<?= $jenis_pesan ?> alert-dismissible fade show">
                    <?= htmlspecialchars($pesan) ?>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Kode Barang</label>
                    <input
                        type="text"
                        name="kode"
                        class="form-control"
                        placeholder="Contoh: BRG006"
                        value="<?= htmlspecialchars($kode) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Masukkan nama barang"
                        value="<?= htmlspecialchars($nama) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input
                        type="number"
                        name="harga"
                        class="form-control"
                        placeholder="Masukkan harga barang"
                        min="0"
                        value="<?= htmlspecialchars((string)$harga) ?>"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Stok Barang</label>
                    <input
                        type="number"
                        name="stok"
                        class="form-control"
                        placeholder="Masukkan jumlah stok"
                        min="0"
                        value="<?= htmlspecialchars((string)$stok) ?>"
                        required>
                </div>

                <button type="submit" class="btn btn-simpan w-100 mb-3">
                    <i class="fa-solid fa-floppy-disk me-2"></i>
                    Simpan Barang
                </button>

                <a href="index.php"
                   class="btn btn-outline-secondary btn-kembali w-100">
                    <i class="fa-solid fa-arrow-left me-2"></i>
                    Kembali
                </a>

            </form>

        </div>
    </div>

    <p class="text-center text-muted small">
        &copy; 2026 Minimarket POS
    </p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
