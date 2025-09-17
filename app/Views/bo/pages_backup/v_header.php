<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title><?php echo $title; ?></title>

	<meta name="description" content="WhatsApp MPP Satya Dahayu">
	<meta name="author" content="duamedia">
	<meta name="robots" content="noindex, nofollow">

	<!-- Open Graph Meta -->
	<meta property="og:title" content="WhatsApp MPP Satya Dahayu">
	<meta property="og:site_name" content="Simtaru">
	<meta property="og:description" content="WhatsApp MPP Satya Dahayu">
	<meta property="og:type" content="website">
	<meta property="og:url" content="">
	<meta property="og:image" content="">

	<!-- Global stylesheets -->
	<link href="<?php echo base_url('assets/bo/css/font.css'); ?>" rel="stylesheet" type="text/css">
	<link href="<?php echo base_url('assets/bo/css/icons/icomoon/styles.css'); ?>" rel="stylesheet" type="text/css">
	<link href="<?php echo base_url('assets/bo/css/bootstrap.min.css'); ?>" rel="stylesheet" type="text/css">
	<link href="<?php echo base_url('assets/bo/css/bootstrap_limitless.min.css'); ?>" rel="stylesheet" type="text/css">
	<link href="<?php echo base_url('assets/bo/css/layout.min.css'); ?>" rel="stylesheet" type="text/css">
	<link href="<?php echo base_url('assets/bo/css/components.min.css'); ?>" rel="stylesheet" type="text/css">
	<link href="<?php echo base_url('assets/bo/css/colors.min.css'); ?>" rel="stylesheet" type="text/css">
	<!-- /global stylesheets -->

	<!-- Core JS files -->
	<script src="<?php echo base_url('assets/bo/js/main/jquery.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/main/bootstrap.bundle.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/loaders/blockui.min.js'); ?>"></script>

	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script src="<?php echo base_url('assets/bo/js/plugins/notifications/sweet_alert.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/forms/wizards/steps.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/extensions/jquery_ui/widgets.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/extensions/jquery_ui/interactions.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/forms/selects/select2.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/forms/styling/uniform.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/ui/moment/moment.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/pickers/daterangepicker.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/pickers/pickadate/picker.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/pickers/pickadate/picker.date.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/ui/perfect_scrollbar.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/tables/datatables/datatables.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/forms/validation/validate.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/media/fancybox.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/visualization/echarts/echarts.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/plugins/editors/ckeditor/ckeditor.js');?>"></script>

	<script src="<?php echo base_url('assets/bo/js/app.js'); ?>"></script>
	<script src="<?php echo base_url('assets/bo/js/custom.js'); ?>"></script>

	<?php
		$admin = session()->get('akses') == 1;
		$operator1 = session()->get('akses') == 2;
		$operator2 = session()->get('akses') == 3;
		$operator3 = session()->get('akses') == 4;
		$operator4 = session()->get('akses') == 5;
		
		$this->model = new \App\Models\Model_app;
		
		$pelmasuk = $this->model->getCountPelMasuk();
		$pelproses = $this->model->getCountPelProses();
		$pelselesai = $this->model->getCountPelSelesai();
		
	?>
</head>

<body class="navbar-top <?php if (isset($sidebar)) { echo $sidebar; } ?>">
	<?php echo session()->getFlashdata('alert'); ?>
	<!-- Main navbar -->
	<div class="navbar navbar-dark bg-primary navbar-expand-md fixed-top">
		<div class="navbar-brand">
			<a href="<?php echo site_url('dashboard'); ?>" class="d-inline-block">
				<img src="<?php echo base_url('assets/landingpage/images/logo/logo-1 white.png');?>" alt="">
			</a>
		</div>

		<div class="d-md-none">
			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-mobile">
				<i class="icon-tree5"></i>
			</button>
			<button class="navbar-toggler sidebar-mobile-main-toggle" type="button">
				<i class="icon-paragraph-justify3"></i>
			</button>
		</div>

		<div class="collapse navbar-collapse" id="navbar-mobile">
			<ul class="navbar-nav">
				<li class="nav-item">
					<a href="#" class="navbar-nav-link sidebar-control sidebar-main-toggle d-none d-md-block">
						<i class="icon-paragraph-justify3"></i>
					</a>
				</li>
			</ul>

			<ul class="navbar-nav ml-auto">
				<li class="nav-item dropdown dropdown-user">
					<a href="#" class="navbar-nav-link dropdown-toggle" data-toggle="dropdown">
						<img src="<?php echo base_url('assets/bo/images/mpp.png'); ?>" class="rounded-circle" alt="">
						<span><?php echo session()->get('nama'); ?></span>
					</a>

					<div class="dropdown-menu dropdown-menu-right">
						<a href="<?php echo site_url('user/profile'); ?>" class="dropdown-item"><i class="icon-user"></i> Profile</a>
						<div class="dropdown-divider"></div>
						<a href="<?php echo site_url('/logout'); ?>" class="dropdown-item"><i class="icon-switch2"></i> Logout</a>
					</div>
				</li>
			</ul>
		</div>
	</div>
	<!-- /main navbar -->


	<!-- Page content -->
	<div class="page-content">

		<!-- Main sidebar -->
		<div class="sidebar sidebar-light sidebar-main sidebar-expand-md sidebar-fixed">

			<!-- Sidebar mobile toggler -->
			<div class="sidebar-mobile-toggler text-center">
				<a href="#" class="sidebar-mobile-main-toggle">
					<i class="icon-arrow-left8"></i>
				</a>
				Navigasi Menu
				<a href="#" class="sidebar-mobile-expand">
					<i class="icon-screen-full"></i>
					<i class="icon-screen-normal"></i>
				</a>
			</div>
			<!-- /sidebar mobile toggler -->


			<!-- Sidebar content -->
			<div class="sidebar-content">

				<!-- User menu -->
				<div class="sidebar-user">
					<div class="card-body">
						<div class="media">
							<div class="mr-3">
								<a href="#"><img src="<?php echo base_url('assets/bo/images/mpp.png'); ?>" width="38" height="38" class="rounded-circle" alt=""></a>
							</div>

							<div class="media-body">
								<div class="media-title font-weight-semibold"><?php echo mb_substr(session()->get('nama'), 0, 20); ?></div>
								<div class="font-size-xs opacity-50">
									<i class="icon-pin font-size-sm"></i><?php echo session()->get('nama_akses'); ?>
								</div>
							</div>

							<div class="ml-3 align-self-center">
								<a href="#" class="text-white"><i class="icon-cog3"></i></a>
							</div>
						</div>
					</div>
				</div>
				<!-- /user menu -->


				<!-- Main navigation -->
				<div class="card card-sidebar-mobile">
					<ul class="nav nav-sidebar" data-nav-type="accordion">

						<!-- Main -->
						<li class="nav-item">
							<a href="<?php echo site_url('dashboard'); ?>" class="nav-link <?php if (isset($aktif_dashboard)) { echo $aktif_dashboard; } ?>">
								<i class="icon-home4"></i>
								<span>Beranda</span>
							</a>
						</li>
						
						<li class="nav-item">
							<a href="<?php echo site_url('wabot'); ?>" class="nav-link <?php if (isset($aktif_wabot)) { echo $aktif_wabot; } ?>">
								<i class="icon-stack"></i>
								<span>WhatsApp Bot</span>
							</a>
						</li>

						<?php if ($admin || $operator1) { ?>
							<li class="nav-item nav-item-submenu <?php if (isset($open_wagateway)) { echo $open_wagateway; } ?>">
								<a href="#" class="nav-link"><i class="icon-mailbox"></i> <span>WhatsApp Gateway</span></a>
								<ul class="nav nav-group-sub" data-submenu-title="WhatsApp">
									<li class="nav-item"><a href="<?php echo site_url('wagateway/pesan'); ?>" class="nav-link <?php if (isset($aktif_wagatewaypesan)) { echo $aktif_wagatewaypesan; } ?>">Kirim Pesan</a></li>
									<li class="nav-item"><a href="<?php echo site_url('wagateway/rekap'); ?>" class="nav-link <?php if (isset($aktif_wagatewayrekap)) { 	echo $aktif_wagatewayrekap; } ?>">Rekap Pesan</a></li>
								</ul>
							</li>
						<?php } ?>
						<?php if ($admin) { ?>
							<li class="nav-item nav-item-submenu <?php if (isset($open_master)) { echo $open_master; } ?>">
								<a href="#" class="nav-link"><i class="icon-server"></i> <span>Master</span></a>
								<ul class="nav nav-group-sub" data-submenu-title="Master">
									<li class="nav-item nav-item-submenu <?php if (isset($open_user)) { echo $open_user; } ?>">
										<a href="#" class="nav-link">User</a>
										<ul class="nav nav-group-sub">
											<li class="nav-item"><a href="<?php echo site_url('master/administrator'); ?>" class="nav-link <?php if (isset($aktif_administrator)) { echo $aktif_administrator; } ?>">Administrator</a></li>
											<li class="nav-item"><a href="<?php echo site_url('master/operator'); ?>" class="nav-link <?php if (isset($aktif_operator)) { echo $aktif_operator; } ?>">Operator</a></li>
											<!--
											<li class="nav-item"><a href="<?php echo site_url('master/petugas'); ?>" class="nav-link <?php if (isset($aktif_petugas)) { echo $aktif_petugas; } ?>">Petugas / Koordinator</a></li>
											<li class="nav-item"><a href="<?php echo site_url('master/pengguna'); ?>" class="nav-link <?php if (isset($aktif_pengguna)) { echo $aktif_pengguna; } ?>">Pengguna / Masyarakat</a></li>
											-->
										</ul>
									</li>
									<li class="nav-item nav-item-submenu <?php if (isset($open_wilayah)) { echo $open_wilayah; } ?>">
										<a href="#" class="nav-link">Wilayah</a>
										<ul class="nav nav-group-sub">
											<li class="nav-item"><a href="<?php echo site_url('master/negara'); ?>" class="nav-link <?php if (isset($aktif_negara)) { echo $aktif_negara; } ?>">Negara</a></li>
											<li class="nav-item"><a href="<?php echo site_url('master/provinsi'); ?>" class="nav-link <?php if (isset($aktif_provinsi)) { echo $aktif_provinsi; } ?>">Provinsi</a></li>
											<li class="nav-item"><a href="<?php echo site_url('master/kabupaten'); ?>" class="nav-link <?php if (isset($aktif_kabupaten)) { echo $aktif_kabupaten; } ?>">Kabupaten</a></li>
											<li class="nav-item"><a href="<?php echo site_url('master/kecamatan'); ?>" class="nav-link <?php if (isset($aktif_kecamatan)) { echo $aktif_kecamatan; } ?>">Kecamatan</a></li>
											<li class="nav-item"><a href="<?php echo site_url('master/desa'); ?>" class="nav-link <?php if (isset($aktif_desa)) { echo $aktif_desa; } ?>">Desa</a></li>
										</ul>
									</li>
									<li class="nav-item"><a href="<?php echo site_url('master/pejabat'); ?>" class="nav-link <?php if (isset($aktif_pejabat)) { echo $aktif_pejabat; } ?>">Pejabat</a></li>
									<li class="nav-item"><a href="<?php echo site_url('master/waserver'); ?>" class="nav-link <?php if (isset($aktif_waserver)) { echo $aktif_waserver; } ?>">Server WhatsApp</a></li>
									<li class="nav-item"><a href="<?php echo site_url('setting'); ?>" class="nav-link <?php if (isset($aktif_setting)) { echo $aktif_setting; } ?>">Setting</a></li>
								</ul>
							</li>
						<?php } ?>
						<!-- /main -->

					</ul>
				</div>
				<!-- /main navigation -->

			</div>
			<!-- /sidebar content -->

		</div>
		<!-- /main sidebar -->


		<!-- Main content -->
		<div class="content-wrapper">

			<?php if ($header != "Peta") { ?>
				<div class="page-header page-header-light">
					<div class="page-header-content header-elements-md-inline">
						<div class="page-title d-flex">
							<h4><i class="icon-arrow-left52 mr-2"></i> <span class="font-weight-semibold"><?php echo strtoupper($header); ?></span> - <?php echo strtoupper($headertitle); ?></h4>
							<a href="#" class="header-elements-toggle text-default d-md-none"><i class="icon-more"></i></a>
						</div>
					</div>
				</div>
			<?php } ?>
			<!-- /page header -->