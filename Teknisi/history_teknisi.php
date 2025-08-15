<?php
// Mulai session dan cek apakah pengguna sudah login
if (empty($_SESSION['ses_level'])) {
    header("Location: login.php"); // Redirect ke halaman login jika belum login
    exit();
}

// Ambil username teknisi dari session
$ditangani_oleh = $_SESSION['ses_username'] ?? ''; // Mengambil username teknisi yang login

if (empty($ditangani_oleh)) {
    die("Username teknisi tidak ditemukan. Harap login kembali.");
}


// Koneksi ke database
include 'inc/koneksi.php';

// Sanitasi input untuk menghindari SQL injection
$ditangani_oleh = $koneksi->real_escape_string($ditangani_oleh);

// Query untuk mengambil data keluhan berdasarkan username teknisi
$query = $koneksi->query("SELECT * FROM tb_keluhanplg WHERE ditangani_oleh = '$ditangani_oleh' ORDER BY tanggal_keluhan DESC");

// Debug: Cek apakah query berjalan
if ($query === false) {
    die("Query Error: " . $koneksi->error);
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Laporan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card">
        <div class="card-header bg-info text-white">
            <h3 class="mb-0">History Laporan</h3>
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
                                <td><?= htmlspecialchars($row['ditangani_oleh']) ?></td>
                                <td><?= htmlspecialchars($row['status']) ?></td>
                                <td><?= date("d-m-Y H:i:s", strtotime($row['tanggal_keluhan'])) ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class="alert alert-warning">Belum ada laporan keluhan yang ditangani oleh Anda.</div>
            <?php } ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
