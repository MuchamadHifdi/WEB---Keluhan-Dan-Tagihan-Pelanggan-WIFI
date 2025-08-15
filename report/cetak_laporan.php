<?php
include "../inc/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <title>Cetak Laporan Teknisi</title>
    <link rel="icon" href="../dist/img/ppadm.png">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .header {
            text-align: center;
        }

        .header img {
            width: 100px;
        }

        .header h2 {
            color: #007bff;
            margin-bottom: 5px;
        }

        .header h4 {
            color: #333;
            margin-top: 0;
        }

        hr {
            border: 1px solid #ddd;
            margin: 20px 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        .table th {
            background-color: #007bff;
            color: white;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #555;
        }

        @media print {
            body {
                background-color: white;
            }

            .container {
                width: 100%;
                margin: 0;
                box-shadow: none;
            }

            .table th {
                background-color: #007bff !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <img src="../dist/img/ppadm.png" alt="Logo">
            <h2>Laporan Teknisi</h2>
            <h4>PT. Azzam Project Digital</h4>
            <hr />
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>ID Keluhan</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Keluhan</th>
                    <th>Ditangani Oleh</th>
                    <th>Status</th>
                    <th>Tanggal Keluhan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = $koneksi->query("SELECT * FROM tb_keluhanplg ORDER BY tanggal_keluhan DESC");

                if ($query->num_rows > 0) {
                    while ($row = $query->fetch_assoc()) {
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_keluhan']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td><?= htmlspecialchars($row['keluhan']) ?></td>
                    <td><?= htmlspecialchars($row['ditangani_oleh'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['status'] ?? '-') ?></td>
                    <td><?= date("d-m-Y H:i:s", strtotime($row['tanggal_keluhan'])) ?></td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="7">Belum ada laporan yang ditangani teknisi.</td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>

        <div class="footer">
            Support By PT. Azzam Project Digital
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>

</html>
