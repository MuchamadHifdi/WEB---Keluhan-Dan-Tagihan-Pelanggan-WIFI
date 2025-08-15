<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">BUAT TAGIHAN</h3>
                </div>
                <form class="form-horizontal" action="" method="post">
                    <div class="box-body">
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Bulan</label>
                            <div class="col-sm-4">
                                <select name="bulan" id="bulan" class="form-control" required>
                                    <option selected>-- Pilih Bulan --</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Tahun</label>
                            <div class="col-sm-4">
                                <select name="tahun" id="tahun" class="form-control" required>
                                    <option>-- Pilih Tahun --</option>
                                    <option>2025</option>
                                    <option>2026</option>
                                    <option>2027</option>
                                </select>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>ID pelanggan</th>
                                        <th>Nama</th>
                                        <th>Paket</th>
                                        <th>Tagihan (Rp.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $sql = $koneksi->query("SELECT p.id_pelanggan, p.nama, k.paket, k.tarif FROM tb_pelanggan p INNER JOIN tb_paket k ON p.id_paket=k.id_paket ORDER BY id_pelanggan");
                                    while ($data = $sql->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><input type="text" name="id_pelanggan[]" class="form-control" value="<?php echo $data['id_pelanggan']; ?>" readonly></td>
                                        <td><input type="text" class="form-control" value="<?php echo $data['nama']; ?>" readonly></td>
                                        <td><input type="text" class="form-control" value="<?php echo $data['paket']; ?>" readonly></td>
                                        <td><input type="text" name="tarif[]" class="form-control" value="<?php echo $data['tarif']; ?>" readonly></td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="box-footer">
                        <a href="?page=buka-tagihan" class="btn btn-warning">Batal</a>
                        <input type="submit" name="Simpan" value="Buat Tagihan" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let bulanSelect = document.getElementById("bulan");
        let tahunSelect = document.getElementById("tahun");
        
        let today = new Date();
        let currentMonth = today.getMonth() + 1;
        let currentYear = today.getFullYear();
        
        let options = tahunSelect.options;
        for (let i = options.length - 1; i >= 0; i--) {
            if (parseInt(options[i].value) < currentYear) {
                options[i].remove();
            }
        }
        
        tahunSelect.addEventListener("change", function() {
            let selectedYear = parseInt(this.value);
            bulanSelect.innerHTML = '<option selected>-- Pilih Bulan --</option>';
            
            let bulanList = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
            
            for (let i = 0; i < 12; i++) {
                if (selectedYear > currentYear || (selectedYear === currentYear && (i + 1) >= currentMonth)) {
                    let option = document.createElement("option");
                    let bulanValue = (i + 1).toString().padStart(2, '0');
                    option.value = bulanValue;
                    option.textContent = bulanValue + " - " + bulanList[i];
                    bulanSelect.appendChild(option);
                }
            }
        });
    });
</script>

<?php
if (isset($_POST['Simpan'])) {
    $aid = $_POST['id_pelanggan'];
    $atarif = $_POST['tarif'];
    $bulan = str_pad($_POST['bulan'], 2, "0", STR_PAD_LEFT);
    $tahun = $_POST['tahun'];

    // Cek apakah bulan tersedia di tb_bulan
    $cek_bulan = mysqli_query($koneksi, "SELECT id_bulan FROM tb_bulan WHERE id_bulan = '$bulan'");
    if (mysqli_num_rows($cek_bulan) == 0) {
        echo "<script>
        Swal.fire({title: 'Buat Tagihan Gagal', text: 'Bulan tidak ditemukan dalam database!', icon: 'error', confirmButtonText: 'OK'})
        </script>";
        exit;
    }

    if (!empty($aid) && !empty($bulan) && !empty($tahun)) {
        foreach ($aid as $index => $iid) {
            if (!empty($iid) && isset($atarif[$index])) {
                $itarif = $atarif[$index];

                $sql_simpan = "INSERT INTO tb_tagihan (bulan, tahun, id_pelanggan, tagihan, status) VALUES (
                    '$bulan',
                    '$tahun',
                    '$iid',
                    '$itarif',
                    'BL'
                )";

                $query_simpan = mysqli_query($koneksi, $sql_simpan);
                if (!$query_simpan) {
                    echo "<script>
                    Swal.fire({title: 'Buat Tagihan Gagal', text: '".mysqli_error($koneksi)."', icon: 'error', confirmButtonText: 'OK'})
                    </script>";
                    exit;
                }
            }
        }

        mysqli_close($koneksi);
        echo "<script>
        Swal.fire({title: 'Buat Tagihan Berhasil', text: '', icon: 'success', confirmButtonText: 'OK'})
        .then((result) => {
            if (result.value) {
                window.location = 'index.php?page=buka-tagihan';
            }
        })
        </script>";
    } else {
        echo "<script>
        Swal.fire({title: 'Buat Tagihan Gagal', text: 'Pastikan semua data terisi dengan benar!', icon: 'error', confirmButtonText: 'OK'})
        </script>";
    }
}
?>
