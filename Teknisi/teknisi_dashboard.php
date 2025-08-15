<?php
session_start();

// Pastikan hanya teknisi yang bisa mengakses halaman ini
if ($_SESSION['ses_level'] != "Teknisi") {
    header("Location: index.php");
    exit();
}

include "inc/koneksi.php"; // Koneksi ke database
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Teknisi</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1>Dashboard Teknisi</h1>
        <p>Selamat datang, <?php echo $_SESSION['ses_nama']; ?>! Anda masuk sebagai Teknisi.</p>

        <!-- Contoh informasi untuk teknisi, seperti jumlah keluhan -->
        <div class="panel panel-info">
            <div class="panel-heading">
                Statistik Teknisi
            </div>
            <div class="panel-body">
                <?php
                // Contoh query untuk menghitung jumlah keluhan yang belum selesai
                $query = "SELECT COUNT(*) AS jumlah_keluhan FROM tbl_keluhan WHERE status = 'Belum Selesai'";
                $result = mysqli_query($conn, $query);
                $data = mysqli_fetch_assoc($result);
                ?>
                <p>Jumlah keluhan yang belum diselesaikan: <strong><?php echo $data['jumlah_keluhan']; ?></strong></p>
            </div>
        </div>
    </div>
</body>
</html>
