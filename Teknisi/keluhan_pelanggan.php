<?php
// Cek apakah session sudah dimulai
if (empty($_SESSION['ses_level']) || $_SESSION['ses_level'] !== 'Teknisi') {
    header("Location: login.php"); // Redirect ke halaman login jika bukan teknisi
    exit();
}

// Ambil nama teknisi yang sedang login
$teknisi_login = $_SESSION['ses_username']; // Ganti dengan sesi yang sesuai

// Atur zona waktu ke Asia/Jakarta
date_default_timezone_set("Asia/Jakarta");

// Koneksi ke database
include 'inc/koneksi.php';

// Proses update status jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id_keluhan = $_POST['id_keluhan'];
    $status = $_POST['status'];

    // Query untuk update status
    $update = $koneksi->query("UPDATE tb_keluhanplg SET status = '$status' WHERE id_keluhan = '$id_keluhan'");

    if ($update) {
        $message = "Status keluhan berhasil diperbarui!";
    } else {
        $message = "Gagal memperbarui status: " . $koneksi->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keluhan Pelanggan</title>
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Keluhan Pelanggan</h3>
        </div>
        <div class="card-body">
            <?php
            // Tampilkan pesan jika ada
            if (isset($message)) {
                $class = strpos($message, "berhasil") !== false ? "alert-success" : "alert-danger";
                echo "<div class='alert $class'>$message</div>";
            }

            // Query untuk mengambil data keluhan hanya yang ditangani oleh teknisi yang sedang login
            $query = $koneksi->query("SELECT * FROM tb_keluhanplg WHERE ditangani_oleh = '$teknisi_login'");
            ?>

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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $query->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id_keluhan'] ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['alamat'] ?></td>
                            <td><?= $row['keluhan'] ?></td>
                            <td><?= $row['ditangani_oleh'] ?></td>
                            <td><?= $row['status'] ?></td>
                            <td>
                                <?php
                                // Format tanggal agar lebih mudah dibaca
                                $tanggal_keluhan = date("d-m-Y H:i:s", strtotime($row['tanggal_keluhan']));
                                echo $tanggal_keluhan;
                                ?>
                            </td>
                            <td>
                                <form method="POST" class="form-inline">
                                    <input type="hidden" name="id_keluhan" value="<?= $row['id_keluhan'] ?>">
                                    <select name="status" class="form-control mr-2" required>
                                        <option value="Menunggu" <?= $row['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                        <option value="Diproses" <?= $row['status'] == 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                                        <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-success">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html>
