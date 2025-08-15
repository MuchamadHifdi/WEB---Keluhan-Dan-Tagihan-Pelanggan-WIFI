<?php
include "inc/koneksi.php";
   
?>


<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Aplikasi AZZAM NET</title>
	<link rel="icon" href="dist/img/komp.png">
	<!-- Tell the browser to be responsive to screen width -->
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	<!-- Bootstrap 3.3.6 -->
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
	<!-- Ionicons -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
	<!-- Theme style -->
	<link rel="stylesheet" href="dist/css/AdminLTE.min.css">

	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>

<body class="text-center"  style="background-image: url('dist/img/bg.jpg');">
	<div class="login-box" >
		<div class="login-logo">

		</div>
		<!-- /.login-logo -->
		<div class="login-box-body" style= "background: #ADD8E6;border-radius: 20px">
			<center>
				<img src="dist/img/ppadm.png" width=200px />
				<h4>
					<marquee><b>
						SELAMAT DATANG
					</b></marquee>
				</h4>
				<BR>
			</center>
			<form action="#" method="post">
				<div class="form-group has-feedback">
					<input type="text" class="form-control" style= "border-radius: 10px" name="username" placeholder="Username" required>
					<span class="glyphicon glyphicon-user form-control-feedback"></span>
				</div>
				<div class="form-group has-feedback">
					<input type="password" class="form-control" style= "border-radius: 10px"name="password" placeholder="Password" required>
					<span class="glyphicon glyphicon-lock form-control-feedback"></span>
				</div>
				<div class="row">
					<div class="col-xs-8">

					</div>
					<!-- /.col -->
					<div class="box-footer" style= "background: #ADD8E6">
						<button type="submit" class="btn btn-primary btn-block btn-flat" style= "border-radius: 10px" name="btnLogin" title="Masuk Sistem">
							<b>M A S U K</b>
						</button>
					</div>
					<!-- /.col -->
				</div>
			</form>
			<!-- /.social-auth-links -->

		</div>
		<!-- /.login-box-body -->
	</div>
	<!-- /.login-box -->
</BR>
</center>
</div>
</div>

	<!-- jQuery 2.2.3 -->
	<script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
	<!-- Bootstrap 3.3.6 -->
	<script src="bootstrap/js/bootstrap.min.js"></script>
	<!-- iCheck -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
	<!-- sweet alert -->
</body>


</html>

<?php 
if (isset($_POST['btnLogin'])) {  

    // Ambil input username/email dan password dari form login
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek login pada tabel tb_pengguna
    $sql_login = "SELECT * FROM tb_pengguna WHERE BINARY username='$username' AND password='$password'";
    $query_login = mysqli_query($koneksi, $sql_login);

    if (!$query_login) {
        die("Query gagal: " . mysqli_error($koneksi));
    }

    $data_login = mysqli_fetch_array($query_login, MYSQLI_BOTH);
    $jumlah_login = mysqli_num_rows($query_login);

    if ($jumlah_login == 1) {
        session_start();
        $_SESSION["ses_id"] = $data_login["id_pengguna"];
        $_SESSION["ses_nama"] = $data_login["nama_pengguna"];
        $_SESSION["ses_username"] = $data_login["username"];
        $_SESSION["ses_password"] = $data_login["password"];
        $_SESSION["ses_level"] = $data_login["level"];

        echo "<script>
            Swal.fire({title: 'Login Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
            }).then((result) => {
                if (result.value) {
                    window.location = 'index.php';
                }
            })
        </script>";
    } else {
        // Jika login di tb_pengguna gagal, cek di tabel tb_pelanggan dengan email
        $sql_login_pelanggan = "SELECT * FROM tb_pelanggan WHERE BINARY nama='$username' AND password='$password'";
        $query_login_pelanggan = mysqli_query($koneksi, $sql_login_pelanggan);

        if (!$query_login_pelanggan) {
            die("Query gagal: " . mysqli_error($koneksi));
        }

        $data_login_pelanggan = mysqli_fetch_array($query_login_pelanggan, MYSQLI_BOTH);
        $jumlah_login_pelanggan = mysqli_num_rows($query_login_pelanggan);
        
        if ($jumlah_login_pelanggan == 1) {
            session_start();
            $_SESSION["ses_id"] = $data_login_pelanggan["id_pelanggan"];
            $_SESSION["ses_nama"] = $data_login_pelanggan["nama"];
            $_SESSION["ses_alamat"] = $data_login_pelanggan["alamat"];
            $_SESSION["ses_no_hp"] = $data_login_pelanggan["no_hp"];
            $_SESSION["ses_email"] = $data_login_pelanggan["email"];
            $_SESSION["ses_password"] = $data_login_pelanggan["password"];
            $_SESSION["ses_level"] = $data_login_pelanggan["level"];
            $_SESSION["ses_id_paket"] = $data_login_pelanggan["id_paket"];

            echo "<script>
                Swal.fire({title: 'Login Berhasil',text: '',icon: 'success',confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'aplication.php';
                    }
                })
            </script>";
        } else {
            echo "<script>
                Swal.fire({title: 'Login Gagal',text: '',icon: 'error',confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.value) {
                        window.location = 'login.php';
                    }
                })
            </script>";
        }
    }
}
?>