<?php
include 'inc/koneksi.php'; // Pastikan file koneksi.php sudah dikonfigurasi dengan benar

// Ambil bulan dan tahun saat ini
date_default_timezone_set('Asia/Jakarta');
$bulan_ini = date('m');
$tahun_ini = date('Y');

// Query untuk mengambil data pemasukan bulan ini
$query = "SELECT t.id_pelanggan, p.nama, SUM(t.tagihan) as total_pemasukan 
          FROM tb_tagihan t 
          JOIN tb_pelanggan p ON t.id_pelanggan = p.id_pelanggan 
          WHERE t.bulan = ? AND t.tahun = ? AND t.status = 'LS' 
          GROUP BY t.id_pelanggan";

$stmt = $koneksi->prepare($query);
$stmt->bind_param("ss", $bulan_ini, $tahun_ini);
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemasukan Bulan Ini</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="container mt-4">
    <div class="card shadow-sm p-4">
        <h2 class="mb-4 text-center text-primary">Pemasukan Bulan <?php echo $bulan_ini; ?> Tahun <?php echo $tahun_ini; ?></h2>
        <div class="table-responsive">
            <table class="table table-striped table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID Pelanggan</th>
                        <th>Nama</th>
                        <th>Total Pemasukan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_pemasukan as $row) { ?>
                        <tr>
                            <td><?php echo $row['id_pelanggan']; ?></td>
                            <td><?php echo $row['nama']; ?></td>
                            <td class="text-end text-success fw-bold">Rp <?php echo number_format($row['total_pemasukan'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <h3 class="text-success fw-bold">Total Pemasukan: Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?></h3>
            <a href="report/cetak_total-pemasukan.php?bulan=<?php echo $bulan_ini; ?>&tahun=<?php echo $tahun_ini; ?>" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Cetak Laporan</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>