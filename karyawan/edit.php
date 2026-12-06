
<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET["id"];
$error = "";

$stmt = $conn->prepare(
    "SELECT * FROM karyawan WHERE id_karyawan = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: index.php");
    exit;
}

$data = $result->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nip = trim($_POST["nip"]);
    $nama = trim($_POST["nama_karyawan"]);
    $jenis_kelamin = $_POST["jenis_kelamin"];
    $alamat = trim($_POST["alamat"]);
    $no_hp = trim($_POST["no_hp"]);
    $id_jabatan = (int) $_POST["id_jabatan"];

    $stmt = $conn->prepare(
        "UPDATE karyawan
         SET nip = ?, nama_karyawan = ?, jenis_kelamin = ?,
             alamat = ?, no_hp = ?, id_jabatan = ?
         WHERE id_karyawan = ?"
    );

    $stmt->bind_param(
        "sssssii",
        $nip,
        $nama,
        $jenis_kelamin,
        $alamat,
        $no_hp,
        $id_jabatan,
        $id
    );

    try {
        $stmt->execute();

        header("Location: index.php");
        exit;

    } catch (mysqli_sql_exception $e) {
        $error = "NIP sudah digunakan atau data gagal diperbarui.";
    }

    $stmt->close();
}

$jabatan = $conn->query(
    "SELECT * FROM jabatan ORDER BY nama_jabatan ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Karyawan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h2 {
            color: #1e40af;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
        }

        button, .btn {
            padding: 12px 18px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn {
            background: #64748b;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 7px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Data Karyawan</h2>

    <?php if ($error != ""): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>NIP</label>
        <input type="text" name="nip"
               value="<?= htmlspecialchars($data["nip"]) ?>" required>

        <label>Nama Karyawan</label>
        <input type="text" name="nama_karyawan"
               value="<?= htmlspecialchars($data["nama_karyawan"]) ?>" required>

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki"
                <?= $data["jenis_kelamin"] == "Laki-laki" ? "selected" : "" ?>>
                Laki-laki
            </option>

            <option value="Perempuan"
                <?= $data["jenis_kelamin"] == "Perempuan" ? "selected" : "" ?>>
                Perempuan
            </option>
        </select>

        <label>Alamat</label>
        <textarea name="alamat" required><?= htmlspecialchars($data["alamat"] ?? "") ?></textarea>

        <label>No HP</label>
        <input type="text" name="no_hp"
               value="<?= htmlspecialchars($data["no_hp"] ?? "") ?>" required>

        <label>Jabatan</label>
        <select name="id_jabatan" required>

            <?php while ($j = $jabatan->fetch_assoc()): ?>

                <option value="<?= $j["id_jabatan"] ?>"
                    <?= $data["id_jabatan"] == $j["id_jabatan"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($j["nama_jabatan"]) ?>
                </option>

            <?php endwhile; ?>

        </select>

        <button type="submit">Update Karyawan</button>

        <a href="index.php" class="btn">Kembali</a>

    </form>

</div>

</body>
</html>
