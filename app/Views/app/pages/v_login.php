<div>
	<img src="<?php echo base_url('assets/app/img/sample/photo/login_1.png');?>" alt="image" class="imaged img-fluid">
	
	<!-- Menu -->
	<div class="section wallet-card-bg" style="margin-top: -30px; width: 100%; box-shadow: 0 0px 0px 0 rgba(0, 0, 0, 0.09);">
		<div class="card-body">
			<h2><h2>Selamat Datang</h2>
			<p class="mb-3">Masukan nomor telepon kamu untuk masuk ke halaman utama.</p>

			<form action="<?= site_url('/homeapp/loginapp') ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<?php 
					if (isset($error)) { echo '<div class="alert alert-danger">' . $error . '</div>'; }
					$validation = \Config\Services::validation();
				?>
					<div class="form-group boxed mt-5">
						<div class="input-wrapper">
							<label class="label">Username</label>
							<input type="text" class="form-control" id="username" name="username" value="<?= old('username'); ?>" placeholder="Masukan Username" autofocus required>
							<i class="clear-input">
								<ion-icon name="close-circle"></ion-icon>
							</i>
						</div>
					</div>
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label">Password</label>
							<input type="password" class="form-control" id="password" name="password" placeholder="Masukan Password" autocomplete="off" required>
							<i class="clear-input">
								<ion-icon name="close-circle"></ion-icon>
							</i>
						</div>
					</div>
					
					<!-- Error -->
				   <?php if( $validation->getError('g-recaptcha-response') ) {?>
						 <div class='text-danger mt-2'>
								* <?= $validation->getError('g-recaptcha-response'); ?>
						 </div>
				   <?php }?>
					
					<div class="form-group basic">
						<div class="g-recaptcha" data-size="normal" data-sitekey="<?= getenv('GOOGLE_RECAPTCHA_SITEKEY') ?>"></div>
					</div>
				<button type="submit" class="btn btn-primary btn-block mt-2">Masuk</button>
			</form>
		</div>
	<!-- * Menu -->
	</div>
</div>

<script src="<?php echo base_url('assets/app/js/lib/bootstrap.bundle.min.js');?>"></script>
<!-- Ionicons -->
<script type="module" src="https://unpkg.com/ionicons@5.4.0/dist/ionicons/ionicons.js"></script>
<!-- Splide -->
<script src="<?php echo base_url('assets/app/js/plugins/splide/splide.min.js');?>"></script>
<script src="<?php echo base_url('assets/app/js/plugins/apexcharts/apexcharts.min.js');?>"></script>
<!-- Base Js File -->
<script src="<?php echo base_url('assets/app/js/base.js');?>"></script>
<!-- iconsax js -->
<script src="<?php echo base_url('assets/app/js/iconsax.js');?>"></script>
