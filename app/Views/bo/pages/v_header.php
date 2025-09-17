<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title><?= $title; ?></title>

	<link href="<?= base_url('assets/bo/fonts/inter/inter.css'); ?>" rel="stylesheet" type="text/css">
	<link href="<?= base_url('assets/bo/icons/phosphor/styles.min.css'); ?>" rel="stylesheet" type="text/css">
	<link href="<?= base_url('assets/bo/icons/fontawesome/styles.min.css'); ?>" rel="stylesheet" type="text/css">
	<link href="<?= base_url('assets/bo/css/ltr/all.min.css'); ?>" id="stylesheet" rel="stylesheet" type="text/css">

	<script src="<?= base_url('assets/bo/demo/demo_configurator.js'); ?>"></script>
	<script src="<?= base_url('assets/bo/js/bootstrap/bootstrap.bundle.min.js'); ?>"></script>

	<script src="<?= base_url('assets/bo/js/jquery/jquery.min.js'); ?>"></script>
	<script src="<?= base_url('assets/bo/js/vendor/tables/datatables/datatables.min.js'); ?>"></script>
	<script src="<?= base_url('assets/bo/js/vendor/tables/datatables/extensions/select.min.js'); ?>"></script>
	<script src="<?= base_url('assets/bo/js/vendor/forms/selects/select2.min.js'); ?>"></script>
	<script src="<?= base_url('assets/bo/js/vendor/notifications/sweet_alert.min.js') ?>"></script>
	<script src="<?= base_url('assets/bo/js/vendor/ui/moment/moment.min.js') ?>"></script>
	<script src="<?= base_url('assets/bo/js/vendor/pickers/daterangepicker.js') ?>"></script>
	<script src="<?= base_url('assets/bo/js/vendor/pickers/datepicker.min.js') ?>"></script>
	<script src="<?= base_url('assets/bo/js/vendor/uploaders/fileinput/fileinput.min.js') ?>"></script>
	<script src="<?= base_url('assets/bo/js/vendor/uploaders/fileinput/plugins/sortable.min.js') ?>"></script>
	<script src="<?= base_url('assets/bo/js/vendor/media/glightbox.min.js') ?>"></script>

	<script src="<?= base_url('assets/bo/js/app.js'); ?>"></script>
	<script src="<?= base_url('assets/bo/js/custom.js'); ?>"></script>
</head>

<body>
	<?= session()->getFlashdata('alert'); ?>
	<?php
	$admin = session()->get('akses') == 1;
	$opdesa = session()->get('akses') == 2;
	$admwisata = session()->get('akses') == 3;
	$opwisata = session()->get('akses') == 4;
	?>
	<div class="navbar navbar-dark navbar-expand-lg navbar-static border-bottom border-bottom-white border-opacity-10">
		<div class="container-fluid">
			<div class="d-flex d-lg-none me-2">
				<button type="button" class="navbar-toggler sidebar-mobile-main-toggle rounded-pill">
					<i class="ph-list"></i>
				</button>
			</div>

			<div class="navbar-brand flex-1 flex-lg-0">
				<a href="<?= site_url('dashboard'); ?>" class="d-inline-flex align-items-center">
					<img src="<?= base_url('assets/bo/images/logo_icon.png'); ?>" alt="">
					<img src="<?= base_url('assets/bo/images/text_epasar_putih.png'); ?>" class="d-none d-sm-inline-block h-16px ms-3" alt="">
				</a>
			</div>

			<ul class="nav flex-row justify-content-end order-1 order-lg-2">
				<li class="nav-item nav-item-dropdown-lg dropdown ms-lg-2">
					<a href="#" class="navbar-nav-link align-items-center rounded-pill p-1" data-bs-toggle="dropdown">
						<div class="status-indicator-container">
							<img src="<?= base_url('assets/bo/images/logo_icon.png'); ?>" class="w-32px h-32px rounded-pill" alt="">
							<span class="status-indicator bg-success"></span>
						</div>
						<span class="d-none d-lg-inline-block mx-lg-2"><?= session()->get('nama'); ?></span>
					</a>

					<div class="dropdown-menu dropdown-menu-end">
						<a href="<?= site_url('user/profile'); ?>" class="dropdown-item">
							<i class="ph-user-circle me-2"></i>
							Profile
						</a>
						<div class="dropdown-divider"></div>
						<a href="<?= site_url('logout'); ?>" class="dropdown-item">
							<i class="ph-sign-out me-2"></i>
							Logout
						</a>
					</div>
				</li>
			</ul>
		</div>
	</div>

	<div class="page-content">

		<div class="sidebar sidebar-main sidebar-expand-lg">

			<div class="sidebar-content">

				<div class="sidebar-section">
					<div class="sidebar-section-body d-flex justify-content-center">
						<h6 class="sidebar-resize-hide flex-grow-1 my-auto">Navigation</h6>
						<div>
							<button type="button" class="btn btn-light btn-icon btn-sm rounded-pill border-transparent sidebar-control sidebar-main-resize d-none d-lg-inline-flex">
								<i class="ph-arrows-left-right"></i>
							</button>

							<button type="button" class="btn btn-light btn-icon btn-sm rounded-pill border-transparent sidebar-mobile-main-toggle d-lg-none">
								<i class="ph-x"></i>
							</button>
						</div>
					</div>
				</div>

				<div class="sidebar-section">
					<ul class="nav nav-sidebar" data-nav-type="accordion">
						<li class="nav-item-header pt-0">
							<div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">Menu Utama</div>
							<i class="ph-dots-three sidebar-resize-show"></i>
						</li>
						<li class="nav-item">
							<a href="<?= site_url('dashboard'); ?>" class="nav-link <?php if (isset($aktif_dashboard)) {
																						echo $aktif_dashboard;
																					} ?>">
								<i class="ph-house"></i>
								<span>
									Dashboard
								</span>
							</a>
						</li>

						<li class="nav-item nav-item-submenu <?php if (isset($open_tiket)) {
																	echo $open_tiket;
																} ?>">
							<a href="#" class="nav-link">
								<i class="ph-ticket"></i>
								<span>Tiket</span>
							</a>
							<ul class="nav-group-sub collapse <?php if (isset($collapse_tiket)) {
																	echo $collapse_tiket;
																} ?>">
								<li class="nav-item nav-item-submenu <?php if (isset($open_subtiket)) {
																			echo $open_subtiket;
																		} ?>">
									<a href="#" class="nav-link">Tiket</a>
									<ul class="nav-group-sub collapse <?php if (isset($collapse_subtiket)) {
																			echo $collapse_subtiket;
																		} ?>">
										<li class="nav-item"><a href="<?= site_url('tiket'); ?>" class="nav-link <?php if (isset($aktif_tiket)) {
																														echo $aktif_tiket;
																													} ?>">Semua</a></li>
										<li class="nav-item"><a href="<?= site_url('tiket?kat=1'); ?>" class="nav-link <?php if (isset($aktif_tiketatraksi)) {
																															echo $aktif_tiketatraksi;
																														} ?>">Event Cvi</a></li>
										<li class="nav-item"><a href="<?= site_url('tiket?kat=2'); ?>" class="nav-link <?php if (isset($aktif_tikethomestay)) {
																															echo $aktif_tikethomestay;
																														} ?>">Campground</a></li>
										<!-- <li class="nav-item"><a href="<?= site_url('tiket?kat=3'); ?>" class="nav-link <?php if (isset($aktif_tiketpaketwisata)) {
																																echo $aktif_tiketpaketwisata;
																															} ?>">Paket Wisata</a></li> -->
										<li class="nav-item"><a href="<?= site_url('tiket?kat=4'); ?>" class="nav-link <?php if (isset($aktif_tiketsouvenir)) {
																															echo $aktif_tiketsouvenir;
																														} ?>">Merchandise</a></li>
									</ul>
								</li>
							</ul>
						</li>

						<li class="nav-item nav-item-submenu <?php if (isset($open_wisata)) {
																	echo $open_wisata;
																} ?>">
							<a href="#" class="nav-link">
								<i class="ph-flower-lotus"></i>
								<span>Wisata</span>
							</a>
							<ul class="nav-group-sub collapse <?php if (isset($collapse_wisata)) {
																	echo $collapse_wisata;
																} ?>">
								<?php if ($admin || $opdesa || $admwisata || $opwisata) { ?>
									<li class="nav-item"><a href="<?= site_url('wisata'); ?>" class="nav-link <?php if (isset($aktif_wisata)) {
																													echo $aktif_wisata;
																												} ?>">Produk Wisata</a></li>
								<?php }
								if ($admin || $opdesa || $admwisata) { ?>
									<li class="nav-item"><a href="<?= site_url('wisata/tarif'); ?>" class="nav-link <?php if (isset($aktif_tariftiket)) {
																														echo $aktif_tariftiket;
																													} ?>">Tarif Tiket</a></li>
								<?php }
								if ($admin || $opdesa) { ?>
									<li class="nav-item"><a href="<?= site_url('wisata/operator'); ?>" class="nav-link <?php if (isset($aktif_operatorwisata)) {
																															echo $aktif_operatorwisata;
																														} ?>">Operator Wisata</a></li>
								<?php } ?>
							</ul>
						</li>

						<li class="nav-item nav-item-submenu <?php if (isset($open_laporan)) {
																	echo $open_laporan;
																} ?>">
							<a href="#" class="nav-link">
								<i class="ph-file-text"></i>
								<span>Laporan</span>
							</a>
							<ul class="nav-group-sub collapse <?php if (isset($collapse_laporan)) {
																	echo $collapse_laporan;
																} ?>">
								<li class="nav-item"><a href="<?= site_url('laporan/pengunjung'); ?>" class="nav-link <?php if (isset($aktif_pengunjung)) {
																															echo $aktif_pengunjung;
																														} ?>">Rekap Pegunjung</a></li>
								<li class="nav-item"><a href="<?= site_url('laporan/pendapatan'); ?>" class="nav-link <?php if (isset($aktif_pendapatan)) {
																															echo $aktif_pendapatan;
																														} ?>">Rekap Pendapatan</a></li>
							</ul>
						</li>

						<?php if ($admin) { ?>
							<li class="nav-item nav-item-submenu <?php if (isset($open_master)) {
																		echo $open_master;
																	} ?>">
								<a href="#" class="nav-link">
									<i class="ph-database"></i>
									<span>Master</span>
								</a>
								<ul class="nav-group-sub collapse <?php if (isset($collapse_master)) {
																		echo $collapse_master;
																	} ?>">
									<li class="nav-item"><a href="<?= site_url('master/banner'); ?>" class="nav-link <?php if (isset($aktif_banner)) {
																															echo $aktif_banner;
																														} ?>">Banner</a></li>
									<li class="nav-item nav-item-submenu <?php if (isset($open_mprodukwisata)) {
																				echo $open_mprodukwisata;
																			} ?>">
										<a href="#" class="nav-link">Produk Wisata</a>
										<ul class="nav-group-sub collapse <?php if (isset($collapse_mprodukwisata)) {
																				echo $collapse_mprodukwisata;
																			} ?>">
											<li class="nav-item"><a href="<?= site_url('master/kategori'); ?>" class="nav-link <?php if (isset($aktif_kategoriwisata)) {
																																	echo $aktif_kategoriwisata;
																																} ?>">Kategori</a></li>
											<li class="nav-item"><a href="<?= site_url('master/jenis'); ?>" class="nav-link <?php if (isset($aktif_jeniswisata)) {
																																echo $aktif_jeniswisata;
																															} ?>">Jenis</a></li>
										</ul>
									</li>
									<li class="nav-item nav-item-submenu <?php if (isset($open_user)) {
																				echo $open_user;
																			} ?>">
										<a href="#" class="nav-link">User</a>
										<ul class="nav-group-sub collapse <?php if (isset($collapse_user)) {
																				echo $collapse_user;
																			} ?>">
											<li class="nav-item"><a href="<?= site_url('master/administrator'); ?>" class="nav-link <?php if (isset($aktif_administrator)) {
																																		echo $aktif_administrator;
																																	} ?>">Administrator</a></li>
											<li class="nav-item"><a href="<?= site_url('master/operator'); ?>" class="nav-link <?php if (isset($aktif_operator)) {
																																	echo $aktif_operator;
																																} ?>">Operator</a></li>
										</ul>
									</li>
									<li class="nav-item nav-item-submenu <?php if (isset($open_wilayah)) {
																				echo $open_wilayah;
																			} ?>">
										<a href="#" class="nav-link">Wilayah</a>
										<ul class="nav-group-sub collapse <?php if (isset($collapse_wilayah)) {
																				echo $collapse_wilayah;
																			} ?>">
											<li class="nav-item"><a href="<?= site_url('master/negara'); ?>" class="nav-link <?php if (isset($aktif_negara)) {
																																	echo $aktif_negara;
																																} ?>">Negara</a></li>
											<li class="nav-item"><a href="<?= site_url('master/provinsi'); ?>" class="nav-link <?php if (isset($aktif_provinsi)) {
																																	echo $aktif_provinsi;
																																} ?>">Provinsi</a></li>
											<li class="nav-item"><a href="<?= site_url('master/kabupaten'); ?>" class="nav-link <?php if (isset($aktif_kabupaten)) {
																																	echo $aktif_kabupaten;
																																} ?>">Kabupaten</a></li>
											<li class="nav-item"><a href="<?= site_url('master/kecamatan'); ?>" class="nav-link <?php if (isset($aktif_kecamatan)) {
																																	echo $aktif_kecamatan;
																																} ?>">Kecamatan</a></li>
											<li class="nav-item"><a href="<?= site_url('master/desa'); ?>" class="nav-link <?php if (isset($aktif_desa)) {
																																echo $aktif_desa;
																															} ?>">Desa / Kelurahan</a></li>
										</ul>
									</li>
									<li class="nav-item"><a href="<?= site_url('master/fasilitas'); ?>" class="nav-link <?php if (isset($aktif_fasilitas)) {
																															echo $aktif_fasilitas;
																														} ?>">Fasilitas</a></li>
									<li class="nav-item"><a href="<?= site_url('master/waserver'); ?>" class="nav-link <?php if (isset($aktif_waserver)) {
																															echo $aktif_waserver;
																														} ?>">Server WhatsApp</a></li>
									<li class="nav-item"><a href="<?= site_url('setting'); ?>" class="nav-link <?php if (isset($aktif_setting)) {
																													echo $aktif_setting;
																												} ?>">Setting</a></li>
								</ul>
							</li>
						<?php } ?>
					</ul>
				</div>
			</div>
		</div>

		<div class="content-wrapper">
			<div class="content-inner">
				<div class="page-header page-header-light shadow">
					<div class="page-header-content d-lg-flex">
						<div class="page-title">
							<h5 class="mb-0">
								<?= ucwords($header); ?> - <span class="fw-normal"><?= ucwords($headertitle); ?></span>
							</h5>
						</div>

						<div class="mb-3 my-lg-auto ms-lg-auto">
							<div class="form-control-feedback form-control-feedback-start">
								<input type="search" class="form-control" placeholder="Search">
								<div class="form-control-feedback-icon">
									<i class="ph-magnifying-glass text-muted"></i>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="content">