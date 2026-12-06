
<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

$query = "SELECT k.*, j.nama_jabatan
          FROM karyawan k
          LEFT JOIN jabatan j
          ON k.id_jabatan = j.id_jabatan
          ORDER BY k.id_karyawan ASC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h2 {
            color: #1e40af;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #1e40af;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .back {
            background: #64748b;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Data Karyawan</h2>

    <a href="tambah.php" class="btn">+ Tambah Karyawan</a>
    <a href="../dashboard.php" class="btn back">Kembali ke Dashboard</a>

    <table>
        <tr>
            <th>No</th>
            <th>NIP</th>
            <th>Nama Karyawan</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Jabatan</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while ($row = $result->fetch_assoc()) {
        ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row["nip"]) ?></td>
            <td><?= htmlspecialchars($row["nama_karyawan"]) ?></td>
            <td><?= htmlspecialchars($row["jenis_kelamin"] ?? "-") ?></td>
            <td><?= htmlspecialchars($row["alamat"] ?? "-") ?></td>
            <td><?= htmlspecialchars($row["no_hp"] ?? "-") ?></td>
            <td><?= htmlspecialchars($row["nama_jabatan"] ?? "-") ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id_karyawan'] ?>">Edit</a>

        <form action="hapus.php" method="POST"
              onsubmit="return confirm('Yakin ingin menghapus karyawan ini?');"
              style="display:inline;">
            <input type="hidden" name="id_karyawan"
                   value="<?= $row['id_karyawan'] ?>">
            <button type="submit">Hapus</button>
        </form>
    </td>
</tr>

<?php
}
?>

</table>

