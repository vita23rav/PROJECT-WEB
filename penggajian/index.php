
<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

$sql = "SELECT p.*, k.nip, k.nama_karyawan
        FROM penggajian p
        JOIN karyawan k ON p.id_karyawan = k.id_karyawan
        ORDER BY p.tahun DESC, p.bulan DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Penggajian</title>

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
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
        }

        .tambah {
            background: #27ae60;
            color: white;
        }

        .dashboard {
            background: #3498db;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Data Penggajian Karyawan</h2>

    <a href="tambah.php" class="tambah">+ Tambah Penggajian</a>
    <a href="../dashboard.php" class="dashboard">Kembali ke Dashboard</a>

    <table>
    <thead>
        <tr>
            <th>No</th>
            <th>NIP</th>
            <th>Nama Karyawan</th>
            <th>Bulan</th>
            <th>Tahun</th>
            <th>Gaji Pokok</th>
            <th>Tunjangan</th>
            <th>Potongan</th>
            <th>Total Gaji</th>
            <th>Tanggal Gaji</th>
            <th>Aksi</th>
        </tr>
    </thead>

        <?php
        $no = 1;

        while ($row = $result->fetch_assoc()) {
        ?>

        <tr>
            <td><?= $no++ ?></td>

            <td><?= htmlspecialchars($row["nip"]) ?></td>

            <td><?= htmlspecialchars($row["nama_karyawan"]) ?></td>

            <td><?= htmlspecialchars($row["bulan"]) ?></td>

            <td><?= htmlspecialchars($row["tahun"]) ?></td>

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
        
            <td>
                <a href="slip.php?id=<?= $row['id_penggajian'] ?>"
                style="background: #2563eb; color: white; padding: 6px 10px; text-decoration: none; border-radius: 5px;">
                Lihat Slip
                </a>
            </td>
        </tr>
        <?php
        }
        ?>

    </table>

</div>

</body>
</html>
