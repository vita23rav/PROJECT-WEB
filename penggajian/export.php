
<?php
session_start();
include "../koneksi.php";

// Proteksi login
if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

// Ambil filter bulan dan tahun
$bulan = $_GET["bulan"] ?? "";
$tahun = $_GET["tahun"] ?? "";

// Nama bulan
$nama_bulan = [
    1 => "Januari",
    2 => "Februari",
    3 => "Maret",
    4 => "April",
    5 => "Mei",
    6 => "Juni",
    7 => "Juli",
    8 => "Agustus",
    9 => "September",
    10 => "Oktober",
    11 => "November",
    12 => "Desember"
];

// Query data penggajian
$query = "SELECT
            k.nip,
            k.nama_karyawan,
            j.nama_jabatan,
            p.bulan,
            p.tahun,
            p.gaji_pokok,
            p.tunjangan,
            p.potongan,
            p.total_gaji,
            p.tanggal_gaji
          FROM penggajian p
          JOIN karyawan k ON p.id_karyawan = k.id_karyawan
          JOIN jabatan j ON k.id_jabatan = j.id_jabatan";

$conditions = [];
$params = [];
$types = "";

if ($bulan !== "" && is_numeric($bulan)) {
    $conditions[] = "p.bulan = ?";
    $params[] = (int) $bulan;
    $types .= "i";
}

if ($tahun !== "" && is_numeric($tahun)) {
    $conditions[] = "p.tahun = ?";
    $params[] = (int) $tahun;
    $types .= "i";
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY p.tahun ASC, p.bulan ASC, k.nama_karyawan ASC";

$stmt = $conn->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Nama file Excel
$filename = "Laporan_Penggajian_" . date("Ymd_His") . ".csv";

// Header download CSV agar dapat dibuka di Excel
header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"$filename\"");

// Buka output
$output = fopen("php://output", "w");

// BOM agar karakter Indonesia terbaca dengan baik di Excel
fwrite($output, "\xEF\xBB\xBF");

// Judul kolom
fputcsv($output, [
    "NIP",
    "Nama Karyawan",
    "Jabatan",
    "Bulan",
    "Tahun",
    "Gaji Pokok",
    "Tunjangan",
    "Potongan",
    "Total Gaji",
    "Tanggal Gaji"
], ";");

// Data penggajian
while ($row = $result->fetch_assoc()) {

    $bulan_angka = (int) $row["bulan"];

    $bulan_text = $nama_bulan[$bulan_angka] ?? "Tidak diketahui";

    fputcsv($output, [
        $row["nip"],
        $row["nama_karyawan"],
        $row["nama_jabatan"],
        $bulan_text,
        $row["tahun"],
        $row["gaji_pokok"],
        $row["tunjangan"],
        $row["potongan"],
        $row["total_gaji"],
        $row["tanggal_gaji"]
    ], ";");
}

fclose($output);
$stmt->close();
exit;
?>
