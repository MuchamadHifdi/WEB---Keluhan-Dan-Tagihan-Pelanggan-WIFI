<?php
// Cek apakah session sudah dimulai dan pengguna sudah login
if (empty($_SESSION['ses_level'])) {
    header("Location: login.php"); // Redirect ke halaman login jika belum login
    exit();
}

// Ambil nama pelanggan dari session
$nama_pelanggan = $_SESSION['ses_nama'] ?? '';

if (empty($nama_pelanggan)) {
    die("Nama pelanggan tidak ditemukan. Harap login kembali.");
}

// Koneksi ke database
include 'inc/koneksi.php';

// Query untuk mengambil data keluhan berdasarkan nama pelanggan yang sedang login
$query = $koneksi->query("SELECT * FROM tb_keluhanplg WHERE nama = '$nama_pelanggan' ORDER BY tanggal_keluhan DESC");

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
    <title>History Laporan</title>
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> -->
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
                            <th>Ditanggani Oleh</th>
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
                <div class="alert alert-warning">Belum ada laporan keluhan Anda.</div>
            <?php } ?>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
