<?php
// Mulai session untuk memastikan pengguna sudah login
if (empty($_SESSION['ses_level'])) {
    header("Location: login.php"); // Redirect ke halaman login jika belum login
    exit();
}

// Koneksi ke database
include 'inc/koneksi.php';

// Query untuk mengambil semua data keluhan tanpa filter berdasarkan teknisi
$query = $koneksi->query("SELECT * FROM tb_keluhanplg ORDER BY tanggal_keluhan DESC");

// Cek apakah query berhasil dijalankan
if ($query === false) {
    die("Error pada query: " . $koneksi->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kinerja Teknisi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Laporan Teknisi</h3>
        </div>
        <div class="card-body">
            <?php if ($query->num_rows > 0) { ?>
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID Keluhan</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Keluhan</th>
                            <th>Ditangani Oleh</th>
                            <th>Status</th>
                            <th>Tanggal Keluhan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $query->fetch_assoc()) { ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id_keluhan']) ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['alamat']) ?></td>
                                <td><?= htmlspecialchars($row['keluhan']) ?></td>
                                <td><?= htmlspecialchars($row['ditangani_oleh'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['status'] ?? '-') ?></td>
                                <td><?= date("d-m-Y H:i:s", strtotime($row['tanggal_keluhan'])) ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <!-- Tombol cetak yang mengarah ke file cetak_laporan.php -->
                <a href="report/cetak_laporan.php" target="_blank" class="btn btn-primary mt-3">Cetak Laporan</a>
            <?php } else { ?>
                <div class="alert alert-warning">Belum ada laporan yang ditangani teknisi.</div>
            <?php } ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
