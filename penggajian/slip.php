
<?php
session_start();
include "../koneksi.php";

// Pastikan admin sudah login
if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

// Ambil ID penggajian dari URL
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("ID penggajian tidak valid.");
}

$id_penggajian = (int) $_GET["id"];

// Ambil data slip gaji
$query = "SELECT
            p.*,
            k.nip,
            k.nama_karyawan,
            k.alamat,
            k.no_hp,
            j.nama_jabatan
          FROM penggajian p
          JOIN karyawan k ON p.id_karyawan = k.id_karyawan
          JOIN jabatan j ON k.id_jabatan = j.id_jabatan
          WHERE p.id_penggajian = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_penggajian);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data slip gaji tidak ditemukan.");
}

// Nama bulan
$nama_bulan = [
    1 => "Januari",
    2 => "Februari",
    3 => "Maret",
    4 => "April",
    5 => "Mei",
    6 => "Juni",
    7 => "Juli",
    8 => "Agustus",
    9 => "September",
    10 => "Oktober",
    11 => "November",
    12 => "Desember"
];

$bulan = (int) $data["bulan"];
$tahun = $data["tahun"];

function rupiah($angka) {
    return "Rp " . number_format((float) $angka, 0, ",", ".");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji Karyawan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .slip {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 35px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #1e3a8a;
            margin-bottom: 5px;
        }

        .header p {
            margin: 5px;
            color: #555;
        }

        h3 {
            color: #1e3a8a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #eaf0ff;
        }

        .total {
            background: #dbeafe;
            font-weight: bold;
            font-size: 18px;
        }

        .tanggal {
            text-align: right;
            margin-top: 30px;
        }

        .ttd {
            text-align: right;
            margin-top: 60px;
        }

        .ttd p {
            margin-right: 40px;
        }

        .buttons {
            text-align: center;
            margin-top: 25px;
        }

        button, .kembali {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }

        button {
            background: #1e3a8a;
        }

        .kembali {
            background: #64748b;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .slip {
                border: none;
                border-radius: 0;
                padding: 20px;
            }

            .buttons {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="slip">

    <div class="header">
        <h1>SLIP GAJI KARYAWAN</h1>
        <p>PERUSAHAAN</p>
        <p>Dokumen Rincian Penggajian Karyawan</p>
    </div>

    <h3>Informasi Karyawan</h3>

    <table>
        <tr>
            <th width="35%">NIP</th>
            <td><?= htmlspecialchars($data["nip"]) ?></td>
        </tr>

        <tr>
            <th>Nama Karyawan</th>
            <td><?= htmlspecialchars($data["nama_karyawan"]) ?></td>
        </tr>

        <tr>
            <th>Jabatan</th>
            <td><?= htmlspecialchars($data["nama_jabatan"]) ?></td>
        </tr>

        <tr>
            <th>Periode Gaji</th>
            <td>
                <?= htmlspecialchars($nama_bulan[$bulan] ?? "Tidak diketahui") ?>
                <?= htmlspecialchars($tahun) ?>
            </td>
        </tr>
    </table>

    <h3>Rincian Gaji</h3>

    <table>
        <tr>
            <th>Komponen</th>
            <th>Jumlah</th>
        </tr>

        <tr>
            <td>Gaji Pokok</td>
            <td><?= rupiah($data["gaji_pokok"]) ?></td>
        </tr>

        <tr>
            <td>Tunjangan</td>
            <td><?= rupiah($data["tunjangan"]) ?></td>
        </tr>

        <tr>
            <td>Potongan</td>
            <td><?= rupiah($data["potongan"]) ?></td>
        </tr>

        <tr class="total">
            <td>Total Gaji Bersih</td>
            <td><?= rupiah($data["total_gaji"]) ?></td>
        </tr>
    </table>

    <div class="tanggal">
        <p>
            Tanggal Gaji:
            <?= htmlspecialchars($data["tanggal_gaji"]) ?>
        </p>
    </div>

    <div class="ttd">
        <p>Mengetahui,</p>
        <p>Admin Penggajian</p>
        <br><br>
        <p>_____________________</p>
    </div>

    <div class="buttons">
        <button onclick="window.print()">Cetak Slip Gaji</button>
        <a href="index.php" class="kembali">Kembali</a>
    </div>

</div>

</body>
</html>
