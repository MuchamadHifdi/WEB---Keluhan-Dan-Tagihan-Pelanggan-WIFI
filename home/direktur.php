<?php
// Mendapatkan bulan dan tahun saat ini
$bulan = date('m');
$tahun = date('Y');

// Pastikan koneksi ke database tersedia
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Total Keluhan
$sql = $koneksi->query("SELECT COUNT(id_keluhan) as total_keluhan FROM tb_keluhanplg");
if (!$sql) {
    die("Error pada query total keluhan: " . $koneksi->error);
}
$data = $sql->fetch_assoc();
$total_keluhan = $data['total_keluhan'];

// Total Pelanggan
$sql = $koneksi->query("SELECT COUNT(id_pelanggan) as huni FROM tb_pelanggan");
if (!$sql) {
    die("Error pada query total pelanggan: " . $koneksi->error);
}
$data = $sql->fetch_assoc();
$huni = $data['huni'];

// Total Pemasukan berdasarkan bulan dan tahun saat ini
$sql = $koneksi->query("SELECT SUM(tagihan) as total_pemasukan FROM tb_tagihan WHERE status = 'LS' AND bulan = '$bulan' AND tahun = '$tahun'");
if (!$sql) {
    die("Error pada query total pemasukan: " . $koneksi->error);
}
$data = $sql->fetch_assoc();
$total_pemasukan = $data['total_pemasukan'] ?? 0;
?>

<section class="content-header">
    <h1>
        <a class="btn btn-danger">
            <b>DASHBOARD | Direktur</b>
        </a>
    </h1>
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <!-- Total Keluhan -->
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="small-box bg-orange">
                <div class="inner">
                    <h2><b><?= $total_keluhan; ?></b></h2>
                    <p>Total Keluhan</p>
                </div>
                <div class="icon">
                    <i class="ion-clipboard"></i>
                </div>
            </div>
        </div>

        <!-- Total Pelanggan -->
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="small-box bg-green">
                <div class="inner">
                    <h2><b><?= $huni; ?></b></h2>
                    <p>Pelanggan</p>
                </div>
                <div class="icon">
                    <i class="ion-person-stalker"></i>
                </div>
              
            </div>
        </div>

        <!-- Total Pemasukan -->
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="small-box bg-blue">
                <div class="inner">
                    <h2><b>Rp <?= number_format($total_pemasukan, 0, ',', '.'); ?></b></h2>
                    <p>Total Pemasukan (<?= date('m/Y'); ?>)</p>
                </div>
                <div class="icon">
                    <i class="ion-cash"></i>
                </div>
               
            </div>
        </div>
    </div>
</section>
