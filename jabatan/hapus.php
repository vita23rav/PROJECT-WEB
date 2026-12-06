
<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

// Pastikan request menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Ambil ID jabatan
$id_jabatan = filter_input(
    INPUT_POST,
    "id_jabatan",
    FILTER_VALIDATE_INT
);

if (!$id_jabatan || $id_jabatan < 1) {
    header("Location: index.php");
    exit;
}

// Proses hapus jabatan
$stmt = $conn->prepare(
    "DELETE FROM jabatan WHERE id_jabatan = ?"
);

$stmt->bind_param("i", $id_jabatan);

try {
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        header("Location: index.php?pesan=hapus_berhasil");
    } else {
        header("Location: index.php?pesan=data_tidak_ditemukan");
    }

    exit;

} catch (mysqli_sql_exception $e) {
    // Jabatan mungkin masih dipakai oleh data karyawan
    header("Location: index.php?pesan=gagal_hapus");
    exit;
}
?>
