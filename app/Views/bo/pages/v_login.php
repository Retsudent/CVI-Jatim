<!-- Content area -->
<div class="content d-flex justify-content-center align-items-center">

	<!-- Login form -->
	<form class="login-form form-validate" action="<?php echo site_url('/prosesloginbo') ?>" method="post">
		<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
		<div class="card mb-0">
			<div class="card-body">
				<?php $validation = \Config\Services::validation(); ?>
				<div class="text-center mb-3">
					<div class="d-inline-flex align-items-center justify-content-center mb-4 mt-2">
						<img src="<?php echo base_url('assets/bo/images/logo.png');?>" class="h-40px" alt="">
					</div>
					<h5 class="mb-0">Login to your account</h5>
					<span class="d-block text-muted">Enter your credentials below</span>
				</div>
				
				<?php
				if (isset($error)) {
					echo '<div class="alert alert-danger">' . $error . '</div>';
				}
				?>

				<div class="mb-3">
					<label class="form-label">Username</label>
					<div class="form-control-feedback form-control-feedback-start">
						<input type="text" class="form-control" name="username" placeholder="Username" value="<?php echo set_value('username'); ?>" autofocus required>
						<div class="form-control-feedback-icon">
							<i class="ph-user-circle text-muted"></i>
						</div>
					</div>
				</div>

				<div class="mb-3">
					<label class="form-label">Password</label>
					<div class="form-control-feedback form-control-feedback-start">
						<input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
						<div class="form-control-feedback-icon">
							<i class="ph-lock text-muted"></i>
						</div>
					</div>
				</div>
				
				<div class="mb-3">
					<label class="form-check form-check-inline">
						<input type="checkbox" class="form-check-input" onclick="showpassword()">
						<span class="form-check-label">Show Password</span>
					</label>
				</div>
				
				<!-- Error -->
			   <?php if( $validation->getError('g-recaptcha-response') ) {?>
					 <div class='text-danger mt-2'>
							* <?= $validation->getError('g-recaptcha-response'); ?>
					 </div>
			   <?php }?>
			   
			   <div class="mb-3">
					<div class="g-recaptcha" data-size="normal" data-sitekey="<?= getenv('GOOGLE_RECAPTCHA_SITEKEY') ?>"></div>
				</div>

				<div class="mb-3">
					<button type="submit" class="btn btn-primary w-100">Sign in</button>
				</div>
			</div>
		</div>
	</form>
	<!-- /login form -->

</div>
<!-- /content area -->

<script>
function showpassword() {
	var x = document.getElementById("password");
	if (x.type === "password") {
		x.type = "text";
	} else {
		x.type = "password";
	}
} 
</script>