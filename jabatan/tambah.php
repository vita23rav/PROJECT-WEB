
<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_jabatan = trim($_POST["nama_jabatan"]);
    $gaji_pokok = $_POST["gaji_pokok"];
    $tunjangan = $_POST["tunjangan"];

    if (
        $nama_jabatan == "" ||
        !is_numeric($gaji_pokok) ||
        !is_numeric($tunjangan) ||
        $gaji_pokok < 0 ||
        $tunjangan < 0
    ) {
        $pesan = "Data tidak valid. Periksa kembali input kamu.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO jabatan (nama_jabatan, gaji_pokok, tunjangan)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param(
            "sii",
            $nama_jabatan,
            $gaji_pokok,
            $tunjangan
        );

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $pesan = "Gagal menambahkan jabatan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jabatan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #2c3e50;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 10px 15px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            color: #3498db;
            text-decoration: none;
        }

        .pesan {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Jabatan</h2>

    <p class="pesan">
        <?= htmlspecialchars($pesan) ?>
    </p>

    <form method="POST">

        <label>Nama Jabatan</label>
        <input
            type="text"
            name="nama_jabatan"
            required
        >

        <label>Gaji Pokok (Rp)</label>
        <input
            type="number"
            name="gaji_pokok"
            min="0"
            required
        >

        <label>Tunjangan (Rp)</label>
        <input
            type="number"
            name="tunjangan"
            min="0"
            required
        >

        <button type="submit">Simpan Jabatan</button>

    </form>

    <a href="index.php">← Kembali ke Data Jabatan</a>

</div>

</body>
</html>
