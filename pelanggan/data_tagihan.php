<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            Data Tagihan
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse">
                    <i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn btn-box-tool" data-widget="remove">
                    <i class="fa fa-remove"></i>
                </button>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Bulan/Tahun</th>
                            <th>Tagihan</th>
                            <th>Status</th>
                            <th>Bukti Transfer</th>
                            <th>Tgl Bayar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $no = 1;
                        $sql = $koneksi->query("SELECT * FROM tb_tagihan WHERE id_pelanggan='$data_id' ORDER BY tgl_bayar ASC");
                        while ($data = $sql->fetch_assoc()) {
                        ?>

                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $data['bulan']; ?> / <?php echo $data['tahun']; ?></td>
                            <td><?php echo rupiah($data['tagihan']); ?></td>
                            <td>
                                <?php $stt = $data['status']; ?>
                                <?php if ($stt == 'BL') { ?>
                                    <span class="label label-danger">Belum Bayar</span>
                                <?php } elseif ($stt == 'LS') { ?>
                                    <span class="label label-info">Lunas</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php 
                                if (!empty($data['bukti_transfer'])) {
                                    $file_path = "pelanggan/uploads/" . basename($data['bukti_transfer']);
                                    $full_path = "http://localhost/AZZAM%20NET/" . $file_path;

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
                                <?php if ($stt == 'LS') {
                                    $tgl = $data['tgl_bayar']; echo date("d-M-Y", strtotime($tgl));
                                } ?>
                            </td>
                            <td>
                                <?php if ($stt == 'BL') { ?>
                                    <a href="?page=bayar-tagihan&id_tagihan=<?php echo $data['id_tagihan']; ?>"

                                        class="btn btn-primary btn-sm">Bayar</a>
                                <?php } ?>
                            </td>
                        </tr>

                        <?php } ?>
                    </tbody>
                </table>
                <!-- /.box-body -->
            </div>
        </div>
    </div>
</section>
