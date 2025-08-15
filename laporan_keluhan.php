<?php
// Atur zona waktu ke Asia/Jakarta
date_default_timezone_set("Asia/Jakarta");

// Periksa apakah pengguna sudah login
if (empty($_SESSION["ses_nama"])) {
    $message = "Harap login terlebih dahulu untuk mengakses halaman ini.";
} else {
    // Ambil data session
    $data_email = $_SESSION["ses_email"] ?? '';
    $data_nama = $_SESSION["ses_nama"] ?? '';
    $data_level = $_SESSION["ses_level"] ?? '';
    $id_pelanggan = $_SESSION['ses_id'] ?? '';

    // Koneksi database
    include 'inc/koneksi.php';

    // Inisialisasi variabel nama dan alamat
    $nama = '';
    $alamat = '';

    // Ambil data nama dan alamat pelanggan berdasarkan id_pelanggan dari session
    if (!empty($id_pelanggan)) {
        $query = $koneksi->query("SELECT nama, alamat FROM tb_pelanggan WHERE id_pelanggan = '$id_pelanggan'");
        if ($query) {
            $data = $query->fetch_assoc();
            $nama = $data['nama'] ?? "Nama tidak ditemukan";
            $alamat = $data['alamat'] ?? "Alamat tidak ditemukan";
        }
    } else {
        $nama = "Nama tidak ditemukan";
        $alamat = "Alamat tidak ditemukan";
    }

    // Proses penyimpanan data keluhan
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $keluhan = $_POST['keluhan'];
        $status = "Menunggu"; // Status default
        $tanggal_keluhan = date("Y-m-d H:i:s"); // Tanggal saat ini

        // Generate ID Keluhan otomatis
        $result = $koneksi->query("SELECT MAX(id_keluhan) as max_id FROM tb_keluhanplg");
        $row = $result->fetch_assoc();
        $max_id = $row['max_id'] ?? 0;
        $new_id = str_pad($max_id + 1, 3, '0', STR_PAD_LEFT);

        // Masukkan data ke tabel tb_keluhanplg
        $insert = $koneksi->query("INSERT INTO tb_keluhanplg (id_keluhan, nama, alamat, keluhan, status, tanggal_keluhan) VALUES ('$new_id', '$nama', '$alamat', '$keluhan', '$status', '$tanggal_keluhan')");

        // Pesan keberhasilan atau kegagalan
        $message = $insert ? "Keluhan berhasil disimpan!" : "Gagal menyimpan keluhan: " . $koneksi->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keluhan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-light">

<div class="container my-5">
    <!-- Tampilkan pesan jika ada -->
    <?php
    if (isset($message)) {
        $class = strpos($message, "berhasil") !== false ? "alert-success" : "alert-danger";
        echo "<div class='alert $class'>$message</div>";
    }
    ?>

    <h2 class="text-center mb-4">Form Laporan Keluhan</h2>

    <form method="POST" action="" class="bg-white p-4 rounded shadow-sm">
        <div class="row mb-3">
            <label for="id_keluhan" class="col-sm-3 col-form-label">ID Keluhan:</label>
            <div class="col-sm-9">
                <?php
                $result = $koneksi->query("SELECT MAX(id_keluhan) as max_id FROM tb_keluhanplg");
                $row = $result->fetch_assoc();
                $max_id = $row['max_id'] ?? 0;
                $new_id = str_pad($max_id + 1, 3, '0', STR_PAD_LEFT);
                echo "<input type='text' id='id_keluhan' class='form-control' value='$new_id' readonly>";
                ?>
            </div>
        </div>

        <div class="row mb-3">
            <label for="nama" class="col-sm-3 col-form-label">Nama Pelanggan:</label>
            <div class="col-sm-9">
                <?php
                echo "<input type='text' id='nama' class='form-control' value='$nama' readonly>";
                ?>
            </div>
        </div>

        <div class="row mb-3">
            <label for="alamat" class="col-sm-3 col-form-label">Alamat:</label>
            <div class="col-sm-9">
                <?php
                echo "<input type='text' id='alamat' class='form-control' value='$alamat' readonly>";
                ?>
            </div>
        </div>

        <div class="row mb-3">
            <label for="keluhan" class="col-sm-3 col-form-label">Keluhan:</label>
            <div class="col-sm-9">
                <textarea name="keluhan" id="keluhan" class="form-control" rows="5" required></textarea>
            </div>
        </div>

        <div class="row mb-3">
            <label for="tanggal" class="col-sm-3 col-form-label">Tanggal:</label>
            <div class="col-sm-9">
                <?php
                $current_date = date("d-m-Y H:i:s");
                echo "<input type='text' id='tanggal' class='form-control' value='$current_date' readonly>";
                ?>
            </div>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-save"></i> Simpan Keluhan
            </button>
        </div>
    </form>

    
</div>

<!-- Tambahkan Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
