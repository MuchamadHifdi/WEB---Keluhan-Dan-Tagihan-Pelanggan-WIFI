<?php
include "../inc/koneksi.php";
include "../inc/rupiah.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<title>Cetak Struk Pembayaran Wifi AZZAM NET</title>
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

		.header h2 {
			color: #007bff;
			margin-bottom: 5px;
		}

		.header h4 {
			color: #333;
			margin-top: 0;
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

		.status-lunas {
			color: green;
			font-weight: bold;
		}

		.status-belum {
			color: red;
			font-weight: bold;
		}

		.footer {
			margin-top: 20px;
			text-align: center;
			font-size: 12px;
			color: #555;
		}
	</style>
</head>

<body>
	<div class="container">
		<div class="header">
			<img src="../dist/img/ppadm.png" alt="Logo" style="width: 100px;">
			<h2>Nota Pembayaran</h2>
			<h4>PT. Azzam Project Digital</h4>
			<hr />
		</div>

		<table class="table">
			<thead>
				<tr>
					<th>Pelanggan</th>
					<th>Paket</th>
					<th>Bulan/Tahun</th>
					<th>Tagihan</th>
					<th>Status</th>
					<th>Tgl Bayar</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$id = $_GET['id_tagihan'];

				$no = 1;
				$sql_tampil = "SELECT p.id_pelanggan, p.nama, p.no_hp, t.id_tagihan, t.tagihan, t.status, t.tgl_bayar, t.bulan, t.tahun, k.id_paket   
				from tb_pelanggan p inner join tb_tagihan t on p.id_pelanggan=t.id_pelanggan 
				inner join tb_paket k on k.id_paket=p.id_paket where status='LS' AND id_tagihan='$id'";
				$query_tampil = mysqli_query($koneksi, $sql_tampil);
				while ($data = mysqli_fetch_array($query_tampil, MYSQLI_BOTH)) {
				?>
				<tr>
					<td>
						<?php echo $data['id_pelanggan']; ?> - <?php echo $data['nama']; ?>
					</td>
					<td>
						<?php echo $data['id_paket']; ?>
					</td>
					<td>
						<?php echo $data['bulan']; ?>/<?php echo $data['tahun']; ?>
					</td>
					<td>
						<?php echo rupiah($data['tagihan']); ?>
					</td>
					<td>
						<?php $stt = $data['status'] ?>
						<?php if ($stt == 'BL') { ?>
							<span class="status-belum">Belum Bayar</span>
						<?php } elseif ($stt == 'LS') { ?>
							<span class="status-lunas">Lunas</span>
						<?php } ?>
					</td>
					<td>
						<?php $tgl = $data['tgl_bayar']; echo date("d-M-Y", strtotime($tgl)) ?>
					</td>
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
