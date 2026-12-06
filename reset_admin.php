
<?php
include "koneksi.php";

$username = "admin";
$password = password_hash("Admin123!", PASSWORD_DEFAULT);
$nama_admin = "Administrator";

$stmt = $conn->prepare(
    "INSERT INTO admin (username, password, nama_admin)
     VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE
     password = VALUES(password),
     nama_admin = VALUES(nama_admin)"
);

$stmt->bind_param("sss", $username, $password, $nama_admin);

if ($stmt->execute()) {
    echo "Password admin berhasil diperbarui!";
    echo "<br>Username: admin";
    echo "<br>Password: Admin123!";
} else {
    echo "Gagal: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
