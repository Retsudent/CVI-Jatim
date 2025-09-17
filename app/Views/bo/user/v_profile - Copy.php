<?php 
	$admin = session()->get('akses') == 1;
	$operator1 = session()->get('akses') == 2;
	$operator2 = session()->get('akses') == 3;
	$operator3 = session()->get('akses') == 4;
	$operator4 = session()->get('akses') == 5;
?>

<!-- Content area -->
<div class="content">

	<!-- Inner container -->
	<div class="d-md-flex align-items-md-start">

		<!-- Left sidebar component -->
		<div class="sidebar sidebar-light bg-transparent sidebar-component sidebar-component-left wmin-300 border-0 shadow-0 sidebar-expand-md">

			<!-- Sidebar content -->
			<div class="sidebar-content">

				<!-- Navigation -->
				<div class="card">
					<div class="card-body bg-indigo-300 text-center card-img-top">
						<div class="card-img-actions d-inline-block mb-3">
							<img class="img-fluid" src="<?= base_url('assets/bo/images/logo-kab-indramayu.png'); ?>" width="170" height="170" alt="">
							<div class="card-img-actions-overlay rounded-circle">
								<a href="#" class="btn btn-outline bg-white text-white border-white border-2 btn-icon rounded-round">
									<i class="icon-plus3"></i>
								</a>
								<a href="#" class="btn btn-outline bg-white text-white border-white border-2 btn-icon rounded-round ml-2">
									<i class="icon-link"></i>
								</a>
							</div>
						</div>

						<h6 class="font-weight-semibold mb-0"><?= mb_substr(session()->get('nama'), 0, 20); ?></h6>
						<span class="d-block opacity-75"><?= session()->get('nama_akses');?></span>
					</div>

					<div class="card-body p-0">
						<ul class="nav nav-sidebar mb-2">
							<li class="nav-item-header">Navigation</li>
							<li class="nav-item">
								<a href="#profile" class="nav-link active" data-toggle="tab">
									<i class="icon-user"></i>
									 Profile Data
								</a>
							</li>
							<li class="nav-item">
								<a href="#keamanan" class="nav-link" data-toggle="tab">
									<i class="icon-lock"></i>
									 Keamanan Akun
								</a>
							</li>
							<!--
							<li class="nav-item">
								<a href="#logaktifitas" class="nav-link" data-toggle="tab">
									<i class="icon-calendar3"></i>
									Log Aktifitas
								</a>
							</li>
							-->
							<li class="nav-item-divider"></li>
							<li class="nav-item">
								<a href="<?= site_url('logout');?>" class="nav-link">
									<i class="icon-switch2"></i>
									Logout
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!-- /navigation -->
			</div>
			<!-- /sidebar content -->

		</div>
		<!-- /left sidebar component -->


		<!-- Right content -->
		<div class="tab-content w-100 overflow-auto">
			<div class="tab-pane fade active show" id="profile">
				<!-- Profile info -->
				<?php foreach($dt_informasi as $row){ ?>
				<div class="card">
					<div class="card-header header-elements-inline">
						<h5 class="card-title">Informasi Profile</h5>
						<div class="header-elements">
							<div class="list-icons">
								<a class="list-icons-item" data-action="collapse"></a>
								<a class="list-icons-item" data-action="reload"></a>
								<a class="list-icons-item" data-action="remove"></a>
							</div>
						</div>
					</div>
					<?php if($admin || $operator1 || $operator2){ ?>
					<div class="card-body">
						<form action="<?= site_url('user/editprofile/'.$row->id_user);?>" method="post">
						<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
							<div class="form-group">
								<div class="row">
									<div class="col-md-6">
										<label>Nama</label>
										<input type="text" id="nama" name="nama" value="<?= $row->nama;?>" class="form-control">
									</div>
									
									<div class="col-md-6">
										<label>Alamat</label>
										<input type="text" id="alamat" name="alamat" value="<?= $row->alamat;?>" class="form-control">
									</div>
								</div>
							</div>

							<div class="form-group">
								<div class="row">
									<div class="col-md-6">
										<label>Nomor WhatsApp</label>
										<input type="tel" id="telp" name="telp" value="<?= $row->telp;?>" class="form-control">
									</div>
									
									<div class="col-md-6">
										<label>Email</label>
										<input type="email" id="email" name="email" value="<?= $row->email;?>" class="form-control">
									</div>
								</div>
							</div>

							<div class="text-right">
								<button type="submit" onclick="return confirm('Anda yakin data sudah benar?')" class="btn btn-primary">Simpan Perubahan</button>
							</div>
						</form>
					</div>
					<?php } else if($operator3){ ?>
					<div class="card-body">
						<form action="<?= site_url('user/editprofileuser/'.$row->id_user);?>" method="post">
						<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
							<div class="alert bg-danger text-white alert-styled-left alert-dismissible text-center">
								<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
								<span class="font-weight-semibold">Perhatian!</span> Anda hanya dapat merubah dapat Nomor WhatsApp
							</div>
			
							<div class="form-group">
								<div class="row">
									<div class="col-md-6">
										<label>No Identitas</label>
										<input type="text" id="no_id" name="no_id" value="<?= $row->no_id;?>" class="form-control" readonly>
									</div>
									<div class="col-md-6">
										<label>Nama Pemilik</label>
										<input type="text" id="nama" name="nama" value="<?= $row->nama;?>" class="form-control" readonly>
									</div>
								</div>
							</div>

							<div class="form-group">
								<div class="row">
									<div class="col-md-6">
										<label>Nama Objek Retribusi</label>
										<input type="text" id="nama_or" name="nama_or" value="<?= $row->nama_or;?>" class="form-control" readonly>
									</div>
									<div class="col-md-6">
										<label>Alamat Objek Retribusi</label>
										<input type="text" id="alamat_or" name="alamat_or" value="<?= $row->alamat_or;?>" class="form-control" readonly>
									</div>
								</div>
							</div>

							<div class="form-group">
								<div class="row">
									<div class="col-md-6">
										<label>Kecamatan</label>
										<input type="text" value="<?= $row->nama_kecamatan;?>" class="form-control" readonly>
									</div>
									<div class="col-md-6">
										<label>Kelurahan</label>
										<input type="text" value="<?= $row->nama_desa;?>" class="form-control" readonly>
									</div>
								</div>
							</div>
							
							<div class="form-group">
								<div class="row">
									<div class="col-md-6">
										<label>Nomor WhatsApp</label>
										<input type="text" id="telp" name="telp" value="<?= $row->telp_or;?>" class="form-control">
									</div>
								</div>
							</div>

							<div class="text-right">
								<button type="submit" onclick="return confirm('Anda yakin data sudah benar?')" class="btn btn-primary">Simpan Perubahan</button>
							</div>
						</form>
					</div>
					<?php } ?>
				</div>
				<?php } ?>
				<!-- /profile info -->
			</div>

			<div class="tab-pane fade" id="keamanan">
				<!-- Account settings -->
				<?php foreach($dt_user as $row){ ?>
				<div class="card">
					<div class="card-header header-elements-inline">
						<h5 class="card-title">Informasi Akun</h5>
						<div class="header-elements">
							<div class="list-icons">
								<a class="list-icons-item" data-action="collapse"></a>
								<a class="list-icons-item" data-action="reload"></a>
								<a class="list-icons-item" data-action="remove"></a>
							</div>
						</div>
					</div>

					<div class="card-body">
						<form action="<?= site_url('user/editkeamanan/'.$row->id_user);?>" method="post">
						<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
							<div id="info"></div>
							
							<div class="form-group">
								<div class="row">
									<div class="col-md-12">
										<label>Username</label>
										<input type="text" id="username" name="username" value="<?= $row->username;?>" class="form-control" required>
									</div>
								</div>
							</div>

							<div class="form-group">
								<div class="row">
									<div class="col-md-12">
										<label>Password Baru</label>
										<input type="password" id="password" name="password" placeholder="Masukan password baru" class="form-control" required>
									</div>
									<!--
									<div class="col-md-6">
										<label>Ulangi Password</label>
										<input type="password" id="repassword" name="repassword" placeholder="Ulangi password baru" class="form-control" required>
									</div>
									-->
								</div>
							</div>

							<div class="text-right">
								<button type="submit" id="simpan" onclick="return confirm('Anda yakin data sudah benar?')" class="btn btn-primary">Simpan Perubahan</button>
							</div>
						</form>
					</div>
				</div>
				<?php } ?>
				<!-- /account settings -->
			</div>

			<div class="tab-pane fade" id="logaktifitas">
				<!-- My inbox -->
				<div class="card">
					<div class="card-header bg-transparent header-elements-inline">
						<h6 class="card-title">My inbox</h6>

						<div class="header-elements">
							<span class="badge bg-blue">25 new today</span>
						</div>
					</div>				
				</div>
				<!-- /my inbox -->
			</div>
		</div>
		<!-- /right content -->

	</div>
	<!-- /inner container -->

</div>
<!-- /content area -->

<script type="text/javascript">
	jQuery(function($) {
		$("#username").keyup(function(){
			if($("#username").val().length>4){
				var user = $("#username").val();
				
				var post_data = {
				   'id': user,
				};
				
				$.ajax({
					type: "GET",
					url : "<?= base_url('objekretribusi/get_cekuser'); ?>",
					cache: false,    
					data: post_data,
					success: function(response){
						var obj = JSON.parse(response);
						if(obj == ""){
							$("#info").html('');
							$("#password").prop('disabled', false);
							$("#repassword").prop('disabled', false);
							$("#simpan").prop('disabled', false);
						} else {
							$("#info").html('<div class="alert alert-danger">Username sudah terdaftar, Gunakan username lain.</div>');
							$("#password").prop('disabled', true);
							$("#repassword").prop('disabled', true);
							$("#simpan").prop('disabled', true);
						}
					}
				});
			} else {
				$("#info").html('<div class="alert alert-danger">Username minimal 6 karakter.</div>');
				$("#password").prop('disabled', true);
				$("#repassword").prop('disabled', true);
				$("#simpan").prop('disabled', true);
			}
		});
		
		/*
		$("#repassword").keyup(function(){
			var pass = $("#password").val();
			var repass = $("#repassword").val();
			if(pass!=repass){
				$("#info").html('<div class="alert alert-danger">Ulangi Password harus sama dengan Password yang telah diberikan.</div>');
				$("#simpan").prop('disabled', true);
			} else {
				$("#info").html('');
				$("#simpan").prop('disabled', false);
			}
		});
		*/
		
		$('#password').password({
			enterPass: 'Masukan kata sandi',
			shortPass: 'Kata sandi terlalu lemah',
			containsField: 'Kata sandi tidak boleh mengandung username',
			steps: {
				// Easily change the steps' expected score here
				13: 'Kata sandi tidak aman',
				33: 'Kata sandi lemah, tambahkan kombinasi huruf & angka',
				82: 'Kata sandi sedang, tambahkan karakter khusus',
				98: 'Kata sandi kuat',
			},
			showPercent: false,
			showText: true, // shows the text tips
			animate: true, // whether or not to animate the progress bar on input blur/focus
			animateSpeed: 'fast', // the above animation speed
			field: '#username', // select the match field (selector or jQuery instance) for better password checks
		}).on('password.score', function (e, score) {
			if (score > 98) {
				$("#simpan").prop('disabled', false);
            } else {
				$("#simpan").prop('disabled', true);
            }
		});
		
		
		/*
		$('#password').password({
			enterPass: 'Masukan kata sandi',
			shortPass: 'Kata sandi terlalu lemah',
			containsField: 'Kata sandi tidak boleh mengandung username',
			steps: {
				// Easily change the steps' expected score here
				13: 'Kata sandi tidak aman',
				33: 'Kata sandi lemah, masukan kombinasi huruf & angka',
				67: 'Kata sandi sedang, masukan karakter khusus',
				94: 'Kata sandi kuat',
			},
			showPercent: false,
			showText: true, // shows the text tips
			animate: false, // whether or not to animate the progress bar on input blur/focus
			animateSpeed: 'fast', // the above animation speed
			field: '#username', // select the match field (selector or jQuery instance) for better password checks
			fieldPartialMatch: true, // whether to check for partials in field
			minimumLength: 4, // minimum password length (below this threshold, the score is 0)
			useColorBarImage: true, // use the (old) colorbar image
			customColorBarRGB: {
				red: [0, 240],
				green: [0, 240],
				blue: 10,
			} // set custom rgb color ranges for colorbar.
		});
		*/
	});
</script>