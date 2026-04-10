<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Inspektorat | Kab. Sampang</title>
	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport">
	<meta content="" name="description">
	<meta content="" name="author">
	<link rel="stylesheet" href="<?php echo base_url()?>template/assets/css/apple/app.min.css">
	<link rel="stylesheet" href="<?php echo base_url()?>template/assets/plugins/ionicons/css/ionicons.min.css">
</head>
<link rel="shortcut icon" href="<?php echo base_url()?>template/assets/img/logo.png">
<body class="pace-top bg-white">
	<div id="page-loader" class="fade show"><span class="spinner"></span></div>
	<div id="page-container" class="fade">
		<div class="login login-with-news-feed">
			<div class="news-feed">
				<div class="news-image" style="background-image: url('<?php echo base_url()?>template/assets/img/login-bg-13.jpeg');"></div>
				<div class="news-caption">
					<h4 class="caption-title">Sistem Informasi Pengawasan</h4>
					<p>Inspektorat Daerah Kabupaten Sampang</p>
				</div>
			</div>
			<div class="right-content">
				<div class="login-header">
					<div class="brand">
						<img src="<?php echo base_url();?>template/assets/img/inspektorat-1.png" alt="" width="370"/>
					</div>
				</div>
				<div class="login-content">
					<form action="<?php echo base_url();?>auth/login" method="post" class="margin-bottom-0">
						<div class="form-group m-b-15">
							<input type="text" class="form-control form-control-lg" id="login-username" name="nip">
						</div>
						<div class="form-group m-b-15">
							<input type="password" class="form-control form-control-lg" id="login-password" name="password">
						</div>
						<div class="login-buttons">
							<button type="submit" name="submit" class="btn btn-success btn-block btn-lg">LOGIN</button>
						</div>
						<hr>
						<p class="text-center text-grey-darker mb-0">
							&copy; Inspektorat Kabupaten Sampang 2020
						</p>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script src="<?php echo base_url()?>template/assets/js/app.min.js"></script>
	<script src="<?php echo base_url()?>template/assets/js/theme/apple.min.js"></script>
</body>
</html>
