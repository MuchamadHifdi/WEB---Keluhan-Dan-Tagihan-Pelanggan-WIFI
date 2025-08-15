<?php
include '../inc/koneksi.php'; // Pastikan koneksi database sudah benar

// Ambil bulan dan tahun dari parameter URL
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Query untuk mengambil data pemasukan bulan ini
$query = "SELECT t.id_pelanggan, p.nama, SUM(t.tagihan) as total_pemasukan 
          FROM tb_tagihan t 
          JOIN tb_pelanggan p ON t.id_pelanggan = p.id_pelanggan 
          WHERE t.bulan = ? AND t.tahun = ? AND t.status = 'LS' 
          GROUP BY t.id_pelanggan";

$stmt = $koneksi->prepare($query);
$stmt->bind_param("ss", $bulan, $tahun);
$stmt->execute();
$result = $stmt->get_result();

// Hitung total pemasukan bulan ini
$total_pemasukan = 0;
$data_pemasukan = [];
while ($row = $result->fetch_assoc()) {
    $data_pemasukan[] = $row;
    $total_pemasukan += $row['total_pemasukan'];
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cetak Laporan Pemasukan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 80%;
            margin: auto;
        }
        .header {
            text-align: center;
        }
        .header h2 {
            color: #007bff;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table th, .table td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        .table th {
            background-color: #007bff;
            color: white;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
        }
        @media print {
            .table th {
                background-color: #007bff !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body onload="window.print();">
    <div class="container">
        <div class="header">
            <h2>Laporan Pemasukan</h2>
            <h4>Bulan <?php echo $bulan; ?> Tahun <?php echo $tahun; ?></h4>
            <hr>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>ID Pelanggan</th>
                    <th>Nama</th>
                    <th>Total Pemasukan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data_pemasukan as $row) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id_pelanggan']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td>Rp <?= number_format($row['total_pemasukan'], 0, ',', '.') ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <h3 class="footer">Total Pemasukan: Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></h3>
    </div>
</body>
</html>
