<?php
// Koneksi ke database
include "inc/koneksi.php";
   
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil ID Paket terbaru dan buat ID baru secara otomatis
$carikode = mysqli_query($koneksi, "SELECT id_paket FROM tb_paket ORDER BY id_paket DESC");
$datakode = mysqli_fetch_array($carikode);
$kode = $datakode['id_paket'];
$urut = substr($kode, 1, 3);
$tambah = (int) $urut + 1;

if (strlen($tambah) == 1) {
    $format = "P" . "00" . $tambah;
} else if (strlen($tambah) == 2) {
    $format = "P" . "0" . $tambah;
} else if (strlen($tambah) == 3) {
    $format = "P" . $tambah;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">TAMBAH PAKET</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse">
                            <i class="fa fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove">
                            <i class="fa fa-remove"></i>
                        </button>
                    </div>
                </div>

                <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label class="col-sm-2 control-label">ID Paket</label>
                            <div class="col-sm-2">
                                <input type="text" class="form-control" id="id_paket" name="id_paket" value="<?php echo $format; ?>" readonly/>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-2 control-label">Paket (MB)</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" id="paket" name="paket" placeholder="Paket" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-2 control-label">Tarif Per Bulan</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" id="tarif" name="tarif" placeholder="Tarif Per Bulan" 
                                       inputmode="numeric" pattern="[0-9]*" required 
                                       onkeypress="return hanyaAngka(event)" 
                                       oninvalid="this.setCustomValidity('Hanya bisa memasukkan angka')" 
                                       oninput="this.setCustomValidity('')">
                            </div>
                        </div>

                        <!-- Tombol Simpan dan Batal -->
                        <div class="box-footer">
                            <a href="?page=data-paket" class="btn btn-default">Batal</a>
                            <input type="submit" name="Simpan" value="Simpan" class="btn btn-primary">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
// Proses Simpan Data
if (isset($_POST['Simpan'])) {
    $id_paket = $_POST['id_paket'];
    $paket = $_POST['paket'];
    $tarif = $_POST['tarif'];

    // Pastikan tarif hanya angka sebelum dimasukkan ke database
    if (!ctype_digit($tarif)) {
        echo "<script>
        Swal.fire({
            title: 'Error!',
            text: 'Tarif hanya boleh berisi angka!',
            icon: 'error',
            confirmButtonText: 'OKE'
        });
        </script>";
    } else {
        $sql_simpan = "INSERT INTO tb_paket (id_paket, paket, tarif) VALUES ('$id_paket', '$paket', '$tarif')";
        $query_simpan = mysqli_query($koneksi, $sql_simpan);

        mysqli_close($koneksi);

        if ($query_simpan) {
            echo "<script>
            Swal.fire({
                title: 'Tambah Data Berhasil',
                text: '',
                icon: 'success',
                confirmButtonText: 'OKE'
            }).then((result) => {
                if (result.value) {
                    window.location = 'index.php?page=data-paket';
                }
            });
            </script>";
        } else {
            echo "<script>
            Swal.fire({
                title: 'Tambah Data Gagal',
                text: '',
                icon: 'error',
                confirmButtonText: 'OKE'
            }).then((result) => {
                if (result.value) {
                    window.location = 'index.php?page=data-paket';
                }
            });
            </script>";
        }
    }
}
?>

<script>
function hanyaAngka(event) {
    var charCode = event.which ? event.which : event.keyCode;
    // Hanya angka (0-9) yang diperbolehkan
    if (charCode < 48 || charCode > 57) {
        event.preventDefault();
        Swal.fire({
            title: 'Error!',
            text: 'Hanya bisa memasukkan angka',
            icon: 'error',
            confirmButtonText: 'OKE'
        });
        return false;
    }
    return true;
}
</script>

</body>
</html>
