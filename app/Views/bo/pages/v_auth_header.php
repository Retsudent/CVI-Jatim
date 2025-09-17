<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title><?= $title;?></title>

	<link href="<?= base_url('assets/bo/fonts/inter/inter.css');?>" rel="stylesheet" type="text/css">
	<link href="<?= base_url('assets/bo/icons/phosphor/styles.min.css');?>" rel="stylesheet" type="text/css">
	<link href="<?= base_url('assets/bo/css/ltr/all.min.css');?>" id="stylesheet" rel="stylesheet" type="text/css">

	<script src="<?= base_url('assets/bo/demo/demo_configurator.js');?>"></script>
	<script src="<?= base_url('assets/bo/js/bootstrap/bootstrap.bundle.min.js');?>"></script>
	
	<script src="<?= base_url('assets/bo/js/jquery/jquery.min.js');?>"></script>
	<script src="<?= base_url('assets/bo/js/vendor/notifications/sweet_alert.min.js')?>"></script>
	
	<script src="<?= base_url('assets/bo/js/app.js');?>"></script>
	<script src="https://www.google.com/recaptcha/api.js"></script>
</head>

<body>
	<?= session()->getFlashdata('alert'); ?>
	<div class="navbar navbar-dark navbar-static py-2">
		<div class="container-fluid">
			<div class="navbar-brand">
				<a href="#" class="d-inline-flex align-items-center">
					<img src="<?= base_url('assets/bo/images/logo_icon.png');?>" alt="">
					<img src="<?= base_url('assets/bo/images/text_epasar_putih.png');?>" class="d-none d-sm-inline-block h-16px ms-3" alt="">
				</a>
			</div>
		</div>
	</div>

	<div class="page-content">

		<div class="content-wrapper">

			<div class="content-inner">