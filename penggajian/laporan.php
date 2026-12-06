
<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

// Filter bulan dan tahun
$bulan = filter_input(INPUT_GET, "bulan", FILTER_VALIDATE_INT);
$tahun = filter_input(INPUT_GET, "tahun", FILTER_VALIDATE_INT);

if (!$bulan || $bulan < 1 || $bulan > 12) {
    $bulan = (int) date("n");
}

if (!$tahun || $tahun < 2020 || $tahun > 2100) {
    $tahun = (int) date("Y");
}

// Ambil data laporan
$stmt = $conn->prepare(
    "SELECT p.*, k.nip, k.nama_karyawan
     FROM penggajian p
     JOIN karyawan k ON p.id_karyawan = k.id_karyawan
     WHERE p.bulan = ? AND p.tahun = ?
     ORDER BY k.nama_karyawan ASC"
);

$stmt->bind_param("ii", $bulan, $tahun);
$stmt->execute();

$result = $stmt->get_result();

// Hitung total pengeluaran gaji
$stmt_total = $conn->prepare(
    "SELECT SUM(total_gaji) AS total_pengeluaran,
            COUNT(*) AS jumlah_karyawan
     FROM penggajian
     WHERE bulan = ? AND tahun = ?"
);

$stmt_total->bind_param("ii", $bulan, $tahun);
$stmt_total->execute();

$data_total = $stmt_total->get_result()->fetch_assoc();

$total_pengeluaran = $data_total["total_pengeluaran"] ?? 0;
$jumlah_karyawan = $data_total["jumlah_karyawan"] ?? 0;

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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penggajian</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #2c3e50;
        }

        .filter {
            margin: 20px 0;
        }

        select, input, button {
            padding: 10px;
            margin-right: 5px;
        }

        button {
            background: #3498db;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .total {
            background: #e8f8f5;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #2c3e50;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
        }

        .cetak {
            background: #27ae60;
            color: white;
            padding: 10px;
            border-radius: 5px;
            text-decoration: none;
        }

        @media print {
            .filter, .dashboard, .cetak {
                display: none;
            }

            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Laporan Penggajian Karyawan</h2>
    
    <a href="export.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
    style="background:#16a34a;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;">
    📥 Export ke Excel
    </a>

    <h3>
        Periode <?= $nama_bulan[$bulan] ?> <?= $tahun ?>
    </h3>

    <form method="GET" class="filter">

        <label>Bulan:</label>

        <select name="bulan">
            <?php foreach ($nama_bulan as $nomor => $nama) { ?>
                <option value="<?= $nomor ?>"
                    <?= $bulan == $nomor ? "selected" : "" ?>>
                    <?= $nama ?>
                </option>
            <?php } ?>
        </select>

        <label>Tahun:</label>

        <input
            type="number"
            name="tahun"
            min="2020"
            max="2100"
            value="<?= $tahun ?>"
            required
        >

        <button type="submit">Tampilkan Laporan</button>

    </form>

    <div class="total">

        <h3>Ringkasan Penggajian</h3>

        <p>
            Jumlah Karyawan:
            <strong><?= $jumlah_karyawan ?> orang</strong>
        </p>

        <p>
            Total Pengeluaran Gaji:
            <strong>
                Rp <?= number_format($total_pengeluaran, 0, ",", ".") ?>
            </strong>
        </p>

    </div>

    <table>

        <tr>
            <th>No</th>
            <th>NIP</th>
            <th>Nama Karyawan</th>
            <th>Gaji Pokok</th>
            <th>Tunjangan</th>
            <th>Potongan</th>
            <th>Total Gaji</th>
            <th>Tanggal Gaji</th>
        </tr>

        <?php
        $no = 1;

        while ($row = $result->fetch_assoc()) {
        ?>

        <tr>
            <td><?= $no++ ?></td>

            <td><?= htmlspecialchars($row["nip"]) ?></td>

            <td><?= htmlspecialchars($row["nama_karyawan"]) ?></td>

            <td>
                Rp <?= number_format($row["gaji_pokok"], 0, ",", ".") ?>
            </td>

            <td>
                Rp <?= number_format($row["tunjangan"], 0, ",", ".") ?>
            </td>

            <td>
                Rp <?= number_format($row["potongan"], 0, ",", ".") ?>
            </td>

            <td>
                Rp <?= number_format($row["total_gaji"], 0, ",", ".") ?>
            </td>

            <td><?= htmlspecialchars($row["tanggal_gaji"]) ?></td>
        </tr>

        <?php
        }
        ?>

    </table>

    <br>

    <button onclick="window.print()" class="cetak">
        Cetak Laporan
    </button>

    <br>

    <a href="../dashboard.php" class="dashboard">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>
