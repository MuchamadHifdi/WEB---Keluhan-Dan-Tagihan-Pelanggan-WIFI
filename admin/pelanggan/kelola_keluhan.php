<?php

include "inc/koneksi.php"; // Menggunakan path yang sama dengan kelola_keluhan.php

// Jika form telah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_keluhan = $_POST['id_keluhan'];
    $ditangani_oleh = $_POST['ditangani_oleh'];

    // Query untuk mengupdate kolom "ditangani_oleh"
    $query_update = "UPDATE tb_keluhanplg SET ditangani_oleh = '$ditangani_oleh', status = 'Diproses' WHERE id_keluhan = '$id_keluhan'";

    // Jalankan query dan cek koneksi
    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>
        alert('Keluhan berhasil diperbarui!');
        window.location.href = '?page=kelola-keluhan';
        </script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// Query Keluhan
$query_keluhan = "SELECT * FROM tb_keluhanplg";
$result_keluhan = mysqli_query($koneksi, $query_keluhan);
if (!$result_keluhan) {
    die("Query keluhan error: " . mysqli_error($koneksi));
}

// Query Teknisi
$query_teknisi = "SELECT username FROM tb_pengguna WHERE level = 'teknisi'";
$result_teknisi = mysqli_query($koneksi, $query_teknisi);
if (!$result_teknisi) {
    die("Query teknisi error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keluhan Pelanggan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Daftar Keluhan Pelanggan</h2>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th>Ditangani Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($result_keluhan)) { ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['alamat']; ?></td>
                        <td><?php echo $row['keluhan']; ?></td>
                        <td>
                            <?php echo ($row['status'] == '') ? 'Belum Ditangani' : $row['status']; ?>
                        </td>
                        <td>
                            <?php if (empty($row['ditangani_oleh'])) { ?>
                                <form method="POST" action="">
                                    <input type="hidden" name="id_keluhan" value="<?php echo $row['id_keluhan']; ?>">
                                    <select name="ditangani_oleh" class="form-control" required>
                                        <option value="">Pilih Teknisi</option>
                                        <?php
                                        mysqli_data_seek($result_teknisi, 0); // Mengembalikan pointer ke awal
                                        while ($teknisi = mysqli_fetch_assoc($result_teknisi)) {
                                            echo "<option value='{$teknisi['username']}'>{$teknisi['username']}</option>";
                                        }
                                        ?>
                                    </select>
                            <?php } else {
                                echo $row['ditangani_oleh'];
                            } ?>
                        </td>
                        <td>
                            <?php if (empty($row['ditangani_oleh'])) { ?>
                                    <button type="submit" class="btn btn-success">KIRIM</button>
                                </form>
                            <?php } else {
                                echo '<span class="badge badge-primary">Terkirim</span>';
                            } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <!-- Tambahkan Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
