
<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

$result = $conn->query(
    "SELECT * FROM jabatan ORDER BY id_jabatan ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jabatan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        h2 {
            color: #2c3e50;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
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

    <h2>Data Jabatan Karyawan</h2>

    <a href="tambah.php" class="tambah">+ Tambah Jabatan</a>
    <a href="../dashboard.php" class="dashboard">Kembali ke Dashboard</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Jabatan</th>
            <th>Gaji Pokok</th>
            <th>Tunjangan</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while ($row = $result->fetch_assoc()) {
        ?>

        <tr>
            <td><?= $no++ ?></td>

            <td>
                <?= htmlspecialchars($row["nama_jabatan"]) ?>
            </td>

            <td>
                Rp <?= number_format($row["gaji_pokok"], 0, ",", ".") ?>
            </td>

            <td>
                Rp <?= number_format($row["tunjangan"], 0, ",", ".") ?>
            <td>
                <a href="edit.php?id=<?= $row['id_jabatan'] ?>">
                 Edit
            </a>

            <form action="hapus.php" method="POST"
            onsubmit="return confirm('Yakin ingin menghapus jabatan ini?');"
             style="display:inline;">

            <input type="hidden" name="id_jabatan"
               value="<?= $row['id_jabatan'] ?>">

             <button type="submit">Hapus</button>
            </form>
            </td>

        </tr>

        <?php
        }
        ?>

    </table>

