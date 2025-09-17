<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title><?= $title; ?></title>
	<meta name="author" content="AMPR">
	<meta name="description" content="Desa Wisata Kare - Kabupaten Madiun">
	<meta name="keywords" content="Desa Wisata Kare - Kabupaten Madiun">
	<meta name="robots" content="INDEX,FOLLOW">

	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<!-- Favicons - Place favicon.ico in the root directory -->
	<link rel="icon" type="image/png" href="<?php echo base_url('assets/landingpage/img/favicons/favicon.png') ?>">
	<meta name="msapplication-TileColor" content="#ffffff">
	<meta name="theme-color" content="#ffffff">


	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800&display=swap" rel="stylesheet">


	<!-- <link rel="stylesheet" href="<?php echo base_url('assets/landingpage/css/app.min.css') ?>"> -->
	<link rel="stylesheet" href="<?php echo base_url('assets/landingpage/css/bootstrap.min.css') ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/landingpage/css/fontawesome.min.css') ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/landingpage/css/magnific-popup.min.css') ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/landingpage/css/slick.min.css') ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/landingpage/css/style.css') ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/landingpage/css/splide.min.css') ?>">
	<!-- Jquery -->
	<script src="<?php echo base_url('assets/landingpage/js/vendor/jquery-3.6.0.min.js') ?>"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
	<?= session()->getFlashdata('alert'); ?>
	<div class="vs-menu-wrapper">
		<div class="vs-menu-area text-center">
			<button class="vs-menu-toggle"><i class="fal fa-times"></i></button>
			<div class="mobile-logo">
				<a href="<?php echo base_url('home') ?>">
					<img src="<?php echo base_url('assets/landingpage/img/logo1.png') ?>" alt="logo">
				</a>
			</div>
			<div class="vs-mobile-menu">
				<ul>
					<li>
						<a href="<?php echo base_url('home') ?>">Beranda</a>
					</li>
					<li>
						<a href="<?php echo base_url('home/tiketlist') ?>">Atraksi Wisata</a>
					</li>
					<li>
						<a href="<?php echo base_url('home/wisatalist') ?>">Paket Wisata</a>
					</li>
					<li>
						<a href="<?php echo base_url('home/homestaylist') ?>">Homestay</a>
					</li>
					<li>
						<a href="<?php echo base_url('home/souvenirlist') ?>">Souvenir</a>
					</li>
				</ul>
			</div>
		</div>
	</div>

	<div class="popup-search-box d-none d-lg-block  ">
		<button class="searchClose"><i class="fal fa-times"></i></button>
		<form action="#">
			<input type="text" class="border-theme" placeholder="What are you looking for">
			<button type="submit"><i class="fal fa-search"></i></button>
		</form>
	</div>


	<header class="vs-header header-layout1">
		<div class="sticky-wrapper">
			<div class="sticky-active">
				<div class="container position-relative z-index-common">
					<div class="row align-items-center justify-content-between">
						<div class="col-auto">
							<div class="vs-logo">
								<a href="<?php echo base_url('home') ?>"><img src="<?php echo base_url('assets/landingpage/img/logo1.png') ?>" alt="logo"></a>
							</div>
						</div>
						<div class="col text-end text-xl-center ">
							<nav class="main-menu menu-style1 d-none d-lg-block">
								<ul>
									<li>
										<a href="<?php echo base_url('home') ?>">Beranda</a>
									</li>
									<li>
										<a href="<?php echo base_url('home/tiketlist') ?>">Atraksi Wisata</a>
									</li>
									<li>
										<a href="<?php echo base_url('home/wisatalist') ?>">Paket Wisata</a>
									</li>
									<li>
										<a href="<?php echo base_url('home/homestaylist') ?>">Homestay</a>
									</li>
									<li>
										<a href="<?php echo base_url('home/souvenirlist') ?>">Souvenir</a>
									</li>
								</ul>
							</nav>
							<button class="vs-menu-toggle d-inline-block d-lg-none vs-menu-toggle-mobile"><i class="fal fa-bars"></i></button>
						</div>
						<div class="col-auto d-none d-xl-block ">
							<div class="header-btns">
								<button class="sideMenuToggler"><i class="fal fa-bars"></i></button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>