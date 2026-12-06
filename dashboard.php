
<?php
session_start();

if (!isset($_SESSION["id_admin"])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// Hitung jumlah seluruh karyawan
$query_karyawan = $conn->query("SELECT COUNT(*) AS total FROM karyawan");
$data_karyawan = $query_karyawan->fetch_assoc();
$total_karyawan = $data_karyawan["total"];

// Hitung seluruh total gaji
$query_gaji = $conn->query("SELECT COALESCE(SUM(total_gaji), 0) AS total FROM penggajian");
$data_gaji = $query_gaji->fetch_assoc();
$total_gaji = $data_gaji["total"];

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

// Ambil data grafik penggajian
$query_grafik = "SELECT
                    bulan,
                    tahun,
                    SUM(total_gaji) AS total_pengeluaran
                 FROM penggajian
                 GROUP BY tahun, bulan
                 ORDER BY tahun ASC, bulan ASC";

$result_grafik = $conn->query($query_grafik);

$labels = [];
$values = [];

while ($row = $result_grafik->fetch_assoc()) {
    $bulan = (int) $row["bulan"];

    $labels[] = ($nama_bulan[$bulan] ?? "Tidak diketahui")
                . " " . $row["tahun"];

    $values[] = (float) $row["total_pengeluaran"];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Penggajian</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #0f172a;
            color: white;
            position: fixed;
            padding: 25px 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 35px;
            color: #60a5fa;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #1e40af;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .header h1 {
            color: #1e293b;
            margin-bottom: 10px;
        }

        .header p {
            color: #64748b;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .summary-card h3 {
            color: #64748b;
            margin-bottom: 15px;
        }

        .summary-card h2 {
            color: #2563eb;
            font-size: 28px;
        }

        .summary-card.gaji h2 {
            color: #16a34a;
            font-size: 24px;
        }

        .chart-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .chart-card h2 {
            color: #1e293b;
            margin-bottom: 20px;
        }

        .chart-container {
            position: relative;
            height: 350px;
            width: 100%;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
        }

        .card h3 {
            color: #1e40af;
            margin-bottom: 15px;
        }

        .card p {
            color: #64748b;
            margin-bottom: 20px;
        }

        .card a {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 7px;
        }

        .card a:hover {
            background: #1d4ed8;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #94a3b8;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>PAYROLL SYSTEM</h2>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="karyawan/index.php">👥 Data Karyawan</a>
        <a href="jabatan/index.php">💼 Data Jabatan</a>
        <a href="penggajian/index.php">💰 Penggajian</a>
        <a href="penggajian/laporan.php">📊 Laporan</a>
        <a href="penggajian/grafik.php">📈 Grafik Penggajian</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="main">

        <div class="header">
            <h1>Dashboard Penggajian</h1>
            <p>Selamat datang di Sistem Informasi Penggajian Karyawan.</p>
        </div>

        <!-- Ringkasan Dashboard -->
        <div class="summary">

            <div class="summary-card">
                <h3>👥 Total Karyawan</h3>
                <h2><?= number_format($total_karyawan, 0, ',', '.') ?> Orang</h2>
            </div>

            <div class="summary-card gaji">
                <h3>💰 Total Gaji Keluar</h3>
                <h2>Rp <?= number_format($total_gaji, 0, ',', '.') ?></h2>
            </div>

        </div>

        <!-- Grafik Penggajian -->
        <div class="chart-card">

            <h2>📊 Grafik Pengeluaran Gaji Bulanan</h2>

            <div class="chart-container">
                <canvas id="grafikGaji"></canvas>
            </div>

        </div>

        <!-- Menu Dashboard -->
        <div class="cards">

            <div class="card">
                <h3>Data Karyawan</h3>
                <p>Mengelola data karyawan perusahaan.</p>
                <a href="karyawan/index.php">Kelola Karyawan</a>
            </div>

            <div class="card">
                <h3>Data Jabatan</h3>
                <p>Mengelola jabatan dan gaji pokok.</p>
                <a href="jabatan/index.php">Kelola Jabatan</a>
            </div>

            <div class="card">
                <h3>Penggajian</h3>
                <p>Mengelola proses penggajian karyawan.</p>
                <a href="penggajian/index.php">Kelola Gaji</a>
            </div>

            <div class="card">
                <h3>Laporan Gaji</h3>
                <p>Melihat laporan penggajian karyawan.</p>
                <a href="penggajian/laporan.php">Lihat Laporan</a>
            </div>

            <div class="card">
                <h3>Grafik Penggajian</h3>
                <p>Melihat visualisasi total pengeluaran gaji bulanan.</p>
                <a href="penggajian/grafik.php">Lihat Grafik</a>
            </div>

        </div>

        <div class="footer">
            © 2026 Sistem Informasi Penggajian Karyawan
        </div>

    </div>

    <script>
    const labels = <?= json_encode($labels) ?>;
    const values = <?= json_encode($values) ?>;

    const ctx = document.getElementById("grafikGaji");

    new Chart(ctx, {
        type: "bar",

        data: {
            labels: labels,

            datasets: [{
                label: "Total Pengeluaran Gaji (Rp)",
                data: values,
                backgroundColor: "rgba(37, 99, 235, 0.7)",
                borderColor: "rgba(30, 58, 138, 1)",
                borderWidth: 2,
                borderRadius: 6
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return "Rp " + value.toLocaleString("id-ID");
                        }
                    }
                }
            }
        }
    });
    </script>

</body>
</html>
