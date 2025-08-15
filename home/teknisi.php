<?php
// Total Keluhan
$sql = $koneksi->query("SELECT COUNT(id_keluhan) as total_keluhan FROM tb_keluhanplg");
while ($data = $sql->fetch_assoc()) {
    $total_keluhan = $data['total_keluhan'];
}

// Keluhan Status "Menunggu"
$sql = $koneksi->query("SELECT COUNT(id_keluhan) as menunggu FROM tb_keluhanplg WHERE status='Menunggu'");
while ($data = $sql->fetch_assoc()) {
    $menunggu = $data['menunggu'];
}

// Keluhan Status "DiProses"
$sql = $koneksi->query("SELECT COUNT(id_keluhan) as DiProses FROM tb_keluhanplg WHERE status='DiProses'");
while ($data = $sql->fetch_assoc()) {
    $DiProses = $data['DiProses'];
}

// Keluhan Status "Selesai"
$sql = $koneksi->query("SELECT COUNT(id_keluhan) as selesai FROM tb_keluhanplg WHERE status='Selesai'");
while ($data = $sql->fetch_assoc()) {
    $selesai = $data['selesai'];
}
?>

<section class="content-header">
    <h1>
        <a class="btn btn-warning">
            <b>DASHBOARD | Teknisi</b>
        </a>
    </h1>
</section>
<hr>
<!-- Main content -->
<section class="content">
    <!-- Small boxes (Stat box) -->
    <div class="row">

        <div class="col-lg-3 col-xs-6">
            <!-- Total Keluhan -->
            <div class="small-box bg-primary">
                <div class="inner">
                    <h2>
                        <b><?= $total_keluhan; ?></b>
                    </h2>
                    <p>Total Keluhan</p>
                </div>
                <div class="icon">
                    <i class="ion-clipboard"></i>
                </div>
                <a href="?page=keluhan_pelanggan" class="small-box-footer">More info
                    <i class="fa fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-6">
            <!-- Keluhan Menunggu -->
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h2>
                        <b><?= $menunggu; ?></b>
                    </h2>
                    <p>Keluhan Menunggu</p>
                </div>
                <div class="icon">
                    <i class="ion-clock"></i>
                </div>
                <a href="?page=keluhan_pelanggan" class="small-box-footer">More info
                    <i class="fa fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-6">
            <!-- Keluhan DiProses -->
            <div class="small-box bg-red">
                <div class="inner">
                    <h2>
                        <b><?= $DiProses; ?></b>
                    </h2>
                    <p>Keluhan Di Proses</p>
                </div>
                <div class="icon">
                    <i class="ion-settings"></i>
                </div>
                <a href="?page=keluhan_pelanggan" class="small-box-footer">More info
                    <i class="fa fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-6">
            <!-- Keluhan Selesai -->
            <div class="small-box bg-green">
                <div class="inner">
                    <h2>
                        <b><?= $selesai; ?></b>
                    </h2>
                    <p>Keluhan Selesai</p>
                </div>
                <div class="icon">
                    <i class="ion-checkmark"></i>
                </div>
                <a href="?page=keluhan_pelanggan" class="small-box-footer">More info
                    <i class="fa fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

    </div>
</section>
