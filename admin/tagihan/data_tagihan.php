<?php
require_once 'inc/rupiah.php';
// Cek apakah variabel POST 'bulan' dan 'tahun' ada
$bulan = isset($_POST["bulan"]) ? $_POST["bulan"] : null;
$tahun = isset($_POST["tahun"]) ? $_POST["tahun"] : null;

// Cek apakah variabel $bulan dan $tahun ada
if (!$bulan || !$tahun) {
    echo "Bulan dan tahun belum diisi!";
    exit;
}

// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "internet");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Query untuk mendapatkan nama bulan berdasarkan ID bulan
$sql = $koneksi->query("SELECT * FROM tb_bulan WHERE id_bulan='$bulan'");
$bl = '';
while ($data = $sql->fetch_assoc()) {
    $bl = $data['bulan'];
}
?>

<section class="content">
    <div class="alert alert-warning alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h4><i class="icon fa fa-info"></i> Data Tagihan</h4>
        <h4>Bulan: <?php echo $bl; ?> - Tahun: <?php echo $tahun; ?></h4>
    </div>

    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">DATA TAGIHAN</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse">
                    <i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn btn-box-tool" data-widget="remove">
                    <i class="fa fa-remove"></i>
                </button>
            </div>
        </div>

        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID PELANGGAN</th>
                            <th>Nama</th>
                            <th>Tagihan</th>
                            <th>Status</th>
                            <th>Bukti Transfer</th> <!-- Add column for image -->
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = $koneksi->query("SELECT p.id_pelanggan, p.nama, p.no_hp, t.id_tagihan, t.tagihan, t.status, t.tgl_bayar, t.bukti_transfer
                                                FROM tb_pelanggan p 
                                                INNER JOIN tb_tagihan t ON p.id_pelanggan = t.id_pelanggan 
                                                WHERE bulan = '$bulan' AND tahun = '$tahun' AND status = 'BL' 
                                                ORDER BY status ASC");
                        while ($data = $sql->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['id_pelanggan']; ?></td>
                                <td><?php echo $data['nama']; ?></td>
                                <td><?php echo rupiah($data['tagihan']); ?></td>
                                <td>
                                    <?php $stt = $data['status']; ?>
                                    <?php if ($stt == 'BL') { ?>
                                        <span class="label label-danger">Belum Bayar</span>
                                    <?php } elseif ($stt == 'LS') { ?>
                                        <span class="label label-primary">Lunas</span> (<?php echo $data['tgl_bayar']; ?>)
                                    <?php } ?>
                                </td>
                                <td>
                                <?php
                                if (!empty($data['bukti_transfer'])) {
                                    $file_path = "pelanggan/uploads/" . basename($data['bukti_transfer']); // Path sesuai folder
                                    $full_path = "http://localhost/AZZAM%20NET/" . $file_path; // URL lengkap

                                    if (file_exists($_SERVER['DOCUMENT_ROOT'] . "/AZZAM NET/" . $file_path)) {
                                        echo "<a href='$full_path' target='_blank'>
                                                <img src='$full_path' width='100'>
                                            </a>";
                                    } else {
                                        echo "File tidak ditemukan";
                                    }
                                } else {
                                    echo "Tidak ada bukti transfer";
                                }
                                ?>

                                </td>
                                <td>
                                    <a href="?page=bayar-tagihan&kode=<?php echo $data['id_tagihan']; ?>" title="Bayar Tagihan" class="btn btn-info">
                                        <i class="glyphicon glyphicon-ok"></i> LUNAS
                                    </a>
                                    <a href="https://api.whatsapp.com/send?phone=<?php echo $data['no_hp']; ?>&text=Salam,%20Bpk/Ibu/Sdr/i%20<?php echo $data['nama']; ?>,%0A
                                    Mohon%20untuk%20melakukan%20pembayaran%20Tagihan%20Internet%20untuk%20Bulan%20<?php echo $bulan; ?>%20Tahun%20<?php echo $tahun; ?>.%20Pembayaran%20bisa%20dengan%20transfer%20ke:%0ARek. Mandiri%0ANo:%20 0383888888%0A a.n:%20AdminKtmNet
                                    %0A%0AKirim%20Bukti%20Pembayaran%20ke%20WA%20ini.%20Terima%20kasih%0A%0A*Admin KTM Cell*" target="_blank" title="Pesan WhatsApp" class="btn btn-gray">
                                        <img src="dist/img/wa2.png">
                                    </a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="box-footer">
            <a href="?page=buka-tagihan" class="btn btn-primary">Kembali</a>
        </div>
    </div>
</section>

<?php
// Fungsi format rupiah (optional, jika belum ada)
?>