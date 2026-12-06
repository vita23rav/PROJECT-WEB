
<?php
session_start();

// Periksa apakah admin sudah login
if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

// Hubungkan ke database
include "../koneksi.php";

// Pastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Ambil ID karyawan
$id_karyawan = filter_input(INPUT_POST, "id_karyawan", FILTER_VALIDATE_INT);

if (!$id_karyawan || $id_karyawan < 1) {
    header("Location: index.php");
    exit;
}

// Hapus data karyawan menggunakan prepared statement
$stmt = $conn->prepare(
    "DELETE FROM karyawan WHERE id_karyawan = ?"
);

$stmt->bind_param("i", $id_karyawan);

try {
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        header("Location: index.php?pesan=hapus_berhasil");
    } else {
        header("Location: index.php?pesan=data_tidak_ditemukan");
    }

    exit;

} catch (mysqli_sql_exception $e) {
    // Data mungkin masih digunakan pada tabel penggajian
    header("Location: index.php?pesan=gagal_hapus");
    exit;
}
?>
