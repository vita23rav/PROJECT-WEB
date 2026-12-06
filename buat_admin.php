
<?php
include "koneksi.php";

$username = "admin";
$password = password_hash("Admin123!", PASSWORD_DEFAULT);
$nama_admin = "Administrator";

$stmt = $conn->prepare(
    "INSERT INTO admin (username, password, nama_admin)
     VALUES (?, ?, ?)"
);

$stmt->bind_param("sss", $username, $password, $nama_admin);

if ($stmt->execute()) {
    echo "Akun admin berhasil dibuat!";
} else {
    echo "Gagal membuat akun: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
