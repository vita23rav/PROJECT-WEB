
<?php
session_start();
include "../koneksi.php";

// Proteksi login admin
if (!isset($_SESSION["id_admin"])) {
    header("Location: ../login.php");
    exit;
}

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

// Ambil total pengeluaran gaji per bulan
$query = "SELECT
            bulan,
            tahun,
            SUM(total_gaji) AS total_pengeluaran
          FROM penggajian
          GROUP BY tahun, bulan
          ORDER BY tahun ASC, bulan ASC";

$result = $conn->query($query);

$labels = [];
$values = [];

while ($row = $result->fetch_assoc()) {
    $bulan = (int) $row["bulan"];
    $tahun = $row["tahun"];

    $labels[] = ($nama_bulan[$bulan] ?? "Bulan tidak diketahui")
                . " " . $tahun;

    $values[] = (float) $row["total_pengeluaran"];
}

// Total keseluruhan pengeluaran
$total_query = "SELECT SUM(total_gaji) AS total FROM penggajian";
$total_result = $conn->query($total_query);
$total_data = $total_result->fetch_assoc();

$total_pengeluaran = $total_data["total"] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Grafik Penggajian</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            background: #1e3a8a;
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        .total {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
        }

        .buttons {
            margin-top: 20px;
        }

        .buttons a {
            display: inline-block;
            padding: 10px 15px;
            background: #1e3a8a;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 8px;
        }

        .buttons a:hover {
            background: #2563eb;
        }

        .chart-container {
            position: relative;
            height: 400px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Dashboard Grafik Penggajian</h1>
        <p>Visualisasi total pengeluaran gaji karyawan setiap bulan.</p>
    </div>

    <div class="card">
        <h3>Total Pengeluaran Gaji Keseluruhan</h3>

        <div class="total">
            Rp <?= number_format($total_pengeluaran, 0, ",", ".") ?>
        </div>
    </div>

    <div class="card">
        <h2>Grafik Pengeluaran Gaji Bulanan</h2>

        <div class="chart-container">
            <canvas id="grafikGaji"></canvas>
        </div>
    </div>

    <div class="buttons">
        <a href="../dashboard.php">Kembali ke Dashboard</a>
        <a href="index.php">Data Penggajian</a>
        <a href="laporan.php">Laporan Penggajian</a>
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
