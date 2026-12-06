
<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

$pesan = "";

$bulan_sekarang = (int) date("n");
$tahun_sekarang = (int) date("Y");

// Ambil data karyawan beserta jabatan
$sql_karyawan = "SELECT k.id_karyawan, k.nip, k.nama_karyawan,
                        j.gaji_pokok, j.tunjangan
                 FROM karyawan k
                 JOIN jabatan j ON k.id_jabatan = j.id_jabatan
                 ORDER BY k.nama_karyawan ASC";

$result_karyawan = $conn->query($sql_karyawan);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_karyawan = filter_input(
        INPUT_POST,
        "id_karyawan",
        FILTER_VALIDATE_INT
    );

    $bulan = filter_input(INPUT_POST, "bulan", FILTER_VALIDATE_INT);
    $tahun = filter_input(INPUT_POST, "tahun", FILTER_VALIDATE_INT);
    $potongan = $_POST["potongan"] ?? "";
    $tanggal_gaji = $_POST["tanggal_gaji"] ?? "";

    if (
    !$id_karyawan ||
    !$bulan || $bulan < 1 || $bulan > 12 ||
    !$tahun || $tahun < 2020 || $tahun > $tahun_sekarang ||
    ($tahun == $tahun_sekarang && $bulan > $bulan_sekarang) ||
    !is_numeric($potongan) || $potongan < 0 ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_gaji)
) {
        $pesan = "Data tidak valid. Periksa kembali input kamu.";
    } else {

        // Ambil gaji pokok dan tunjangan berdasarkan jabatan karyawan
        $stmt_karyawan = $conn->prepare(
            "SELECT j.gaji_pokok, j.tunjangan
             FROM karyawan k
             JOIN jabatan j ON k.id_jabatan = j.id_jabatan
             WHERE k.id_karyawan = ?"
        );

        $stmt_karyawan->bind_param("i", $id_karyawan);
        $stmt_karyawan->execute();

        $result_data = $stmt_karyawan->get_result();
        $data_karyawan = $result_data->fetch_assoc();

        if (!$data_karyawan) {
            $pesan = "Karyawan tidak ditemukan.";
        } else {

            $gaji_pokok = (int) $data_karyawan["gaji_pokok"];
            $tunjangan = (int) $data_karyawan["tunjangan"];
            $potongan = (int) $potongan;

            // Hitung total gaji
            $total_gaji = $gaji_pokok + $tunjangan - $potongan;

            if ($total_gaji < 0) {
                $pesan = "Potongan tidak boleh melebihi jumlah gaji.";
            } else {

                $stmt = $conn->prepare(
                    "INSERT INTO penggajian
                    (id_karyawan, bulan, tahun, gaji_pokok,
                     tunjangan, potongan, total_gaji, tanggal_gaji)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "iiiiiiis",
                    $id_karyawan,
                    $bulan,
                    $tahun,
                    $gaji_pokok,
                    $tunjangan,
                    $potongan,
                    $total_gaji,
                    $tanggal_gaji
                );

                try {
                    $stmt->execute();

                    header("Location: index.php");
                    exit;

                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() == 1062) {
                        $pesan = "Penggajian karyawan untuk bulan dan tahun tersebut sudah ada.";
                    } else {
                        $pesan = "Terjadi kesalahan saat menyimpan penggajian.";
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Penggajian</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 550px;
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

        select, input {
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

    <h2>Tambah Penggajian</h2>

    <p class="pesan">
        <?= htmlspecialchars($pesan) ?>
    </p>

    <form method="POST">

        <label>Nama Karyawan</label>

        <select name="id_karyawan" required>
            <option value="">-- Pilih Karyawan --</option>

            <?php while ($karyawan = $result_karyawan->fetch_assoc()) { ?>

                <option value="<?= $karyawan["id_karyawan"] ?>">
                    <?= htmlspecialchars($karyawan["nip"]) ?>
                    -
                    <?= htmlspecialchars($karyawan["nama_karyawan"]) ?>
                </option>

            <?php } ?>
        </select>

        <label>Bulan Penggajian</label>

        <select name="bulan" required>
            <option value="">-- Pilih Bulan --</option>
            <option value="1">Januari</option>
            <option value="2">Februari</option>
            <option value="3">Maret</option>
            <option value="4">April</option>
            <option value="5">Mei</option>
            <option value="6">Juni</option>
            <option value="7">Juli</option>
            <option value="8">Agustus</option>
            <option value="9">September</option>
            <option value="10">Oktober</option>
            <option value="11">November</option>
            <option value="12">Desember</option>
        </select>

        <label>Tahun Penggajian</label>

    <input
    type="number"
    name="tahun"
    min="2020"
    max="<?= date('Y') ?>"
    value="<?= date('Y') ?>"
    required
    >

        <label>Potongan Gaji (Rp)</label>

        <input
            type="number"
            name="potongan"
            min="0"
            value="0"
            required
        >

        <label>Tanggal Gaji</label>

        <input
            type="date"
            name="tanggal_gaji"
            value="<?= date('Y-m-d') ?>"
            required
        >

        <button type="submit">Simpan Penggajian</button>

    </form>

    <a href="index.php">← Kembali ke Data Penggajian</a>

</div>

</body>
</html>
