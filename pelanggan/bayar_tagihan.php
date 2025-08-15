<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "internet");

// Periksa apakah pengguna sudah login
if (!isset($_SESSION["ses_id"]) || empty($_SESSION["ses_id"])) {
    echo "Harap login terlebih dahulu untuk mengakses halaman ini.";
    exit;
}

$id_pelanggan = $_SESSION['ses_id'] ?? '';

// Ambil id_tagihan dari URL
if (!isset($_GET['id_tagihan'])) {
    echo "ID tagihan tidak ditemukan!";
    exit;
}

$id_tagihan = $_GET['id_tagihan'];

// Ambil data tagihan
$query = $koneksi->prepare("SELECT p.nama, p.id_pelanggan, t.tagihan, t.bulan, t.tahun 
                            FROM tb_pelanggan p 
                            JOIN tb_tagihan t ON p.id_pelanggan = t.id_pelanggan 
                            WHERE t.id_tagihan = ? AND p.id_pelanggan = ?");
$query->bind_param("ss", $id_tagihan, $id_pelanggan);
$query->execute();
$result = $query->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "Data tidak ditemukan atau Anda tidak memiliki akses ke tagihan ini.";
    exit;
}

// Proses submit pembayaran
if (isset($_POST['submit'])) {
    if (!empty($_FILES['bukti_transfer']['name'])) {
        $bukti_transfer = $_FILES['bukti_transfer'];
        $file_name = $bukti_transfer['name'];
        $file_tmp = $bukti_transfer['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png'];

        if (in_array($file_ext, $allowed_ext)) {
            $new_file_name = "bukti_" . time() . "." . $file_ext;
            $upload_dir = __DIR__ . "/uploads/";
            $upload_path = $upload_dir . $new_file_name;

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true); // Buat folder jika belum ada
            }

            if (move_uploaded_file($file_tmp, $upload_path)) {
                $db_path = "uploads/" . $new_file_name;
                $koneksi->query("UPDATE tb_tagihan SET bukti_transfer='$db_path' WHERE id_tagihan='$id_tagihan'");
                echo "<script>
                Swal.fire({
                    title: 'Pembayaran berhasil',
                    text: 'Silakan tunggu konfirmasi admin.',
                    icon: 'success',
                    confirmButtonText: 'OKE'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'aplication.php?page=data-tagihan';
                    }
                });
                </script>";
            } else {
                echo "<script>alert('Gagal mengunggah file. Periksa izin folder uploads.');</script>";
            }
        } else {
            echo "<script>alert('File harus berupa JPG, JPEG, atau PNG.');</script>";
        }
    } else {
        echo "<script>alert('Silakan unggah bukti transfer.');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bayar Tagihan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-light">
<div class="container my-5">
<h2 class="text-center mb-4">Form Pembayaran Tagihan</h2>
<form action="" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
    <div class="row mb-3">
        <label class="col-sm-3 col-form-label">ID Tagihan:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" value="<?php echo $data['id_pelanggan']; ?>" readonly>
        </div>
    </div>
    <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Nama:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" value="<?php echo $data['nama']; ?>" readonly>
        </div>
    </div>
    <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Bulan:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" value="<?php echo $data['bulan']; ?>" readonly>
        </div>
    </div>
    <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Tahun:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" value="<?php echo $data['tahun']; ?>" readonly>
        </div>
    </div>
    <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Tagihan:</label>
        <div class="col-sm-9">
            <input type="text" class="form-control" value="Rp <?php echo number_format($data['tagihan'], 0, ',', '.'); ?>" readonly>
        </div>
    </div>
    <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Unggah Bukti Transfer:</label>
        <div class="col-sm-9">
            <input type="file" name="bukti_transfer" class="form-control-file" accept="image/*" required>
        </div>
    </div>
    <div class="text-end">
        <button type="submit" name="submit" class="btn btn-primary">Bayar</button>
    </div>
</form>

</div>
</body>
</html>