<?php echo session()->getFlashdata('sukses'); ?>
<div class="content d-flex justify-content-center align-items-center">

	<form class="login-form form-validate" action="<?php echo site_url('/prosesloginbo') ?>" method="post">
		<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
		<div class="card mb-0">
			<div class="card-body">
				<?php $validation = \Config\Services::validation(); ?>
				<div class="text-center mb-3">
					<a href="#" class="d-inline-block mt-1 mb-2">
						<img src="<?php echo base_url('assets/bo/images/mpp.png'); ?>" class="img-fluid" width="100" alt="">
					</a>

					<h5 class="mb-0">LOGIN</h5>
					<span class="d-block text-muted">MPP SATYA DAHAYU</span>
				</div>

				<?php
				if (isset($error)) {
					echo '<div class="alert alert-danger">' . $error . '</div>';
				}
				?>

				<div class="form-group form-group-feedback form-group-feedback-left">
					<input type="text" class="form-control" name="username" placeholder="Username" value="<?php echo set_value('username'); ?>" autofocus required>
					<div class="form-control-feedback">
						<i class="icon-user text-muted"></i>
					</div>
				</div>

				<div class="form-group form-group-feedback form-group-feedback-left">
					<input type="password" class="form-control" name="password" placeholder="Password" required>
					<div class="form-control-feedback">
						<i class="icon-lock2 text-muted"></i>
					</div>
				</div>
				
				<!-- Error -->
			   <?php if( $validation->getError('g-recaptcha-response') ) {?>
					 <div class='text-danger mt-2'>
							* <?= $validation->getError('g-recaptcha-response'); ?>
					 </div>
			   <?php }?>
				
				<div class="form-group mb-3">
					<div class="g-recaptcha" data-size="normal" data-sitekey="<?= getenv('GOOGLE_RECAPTCHA_SITEKEY') ?>"></div>
				</div>
				
				<div class="form-group">
					<button type="submit" class="btn btn-primary btn-block">Login <i class="icon-circle-right2 ml-2"></i></button>
				</div>
			</div>
		</div>
	</form>

</div>