 <main>
    <!-- signin-email start -->
    <section class="auth signin-email">
      <div class="page-title text-center">
        <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
          <img src="<?= base_url('assets/travgo/assets/svg/arrow-left-black.svg'); ?>" alt="Icon">
        </button>
        <h3 class="main-title">Sign In</h3>
      </div>
      <div class="auth-form">
        <form action="<?= base_url('authapp/loginProcess'); ?>" method="post">
		 <?= csrf_field(); ?>
		 <?php if (session()->get('error')) { ?>
              <div class="alert alert-danger"><?= session()->get('error'); ?></div>
            <?php } ?>
			

          <div class="d-flex flex-column gap-16">
            <div>
              <label for="name">Nomor WhatssApp</label>
              <input type="text" id="name" name="user_name" placeholder="Masukkan Nomor WhatssApp" class="input-field d-block" value="<?= old('user_name'); ?>" required>
            </div>
			<?php if (session()->get('errors.user_name')) { ?>
              <div class="text-danger"><?= session()->get('errors.user_name'); ?></div>
            <?php } ?>
            <div>
              <label for="lpass">Password</label>
              <div class="position-relative">
                <input type="password" id="password" data-pssws-shown="false" name="user_password" placeholder="Enter your password" class="input-psswd input-field d-block"  value="<?= old('user_password'); ?>" required>
                <button type="button" class="eye-btn">
                  <span class="eye-off">
                    <img src="<?= base_url('assets/travgo/assets/svg/eye-off.svg'); ?>" alt="Eye Off">
                  </span>
                  <span class="eye-on d-none">
                    <img src="<?= base_url('assets/travgo/assets/svg/eye-on.svg'); ?>" alt="Eye Off">
                  </span>
                </button>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-8">
                <input type="checkbox" id="lremember" class="input-field-checkbox d-block">
                <label for="lremember" class="checkbox-label">Remember Me</label>
              </div>
              <a href="forgot-password.html" class="fs-14 fw-600 forgot-pass d-inline-block">Forgot Password</a>
            </div>
			<?php if (session()->get('errors.user_password')) { ?>
              <div class="text-danger"><?= session()->get('errors.user_password'); ?></div>
            <?php } ?>
          </div>
          <button type="submit" class="btn-primary">Sign In</button>
        </form>
		
 
        <h6>Don’t have an account? <a href="signup.html">Sign Up</a></h6>
      </div>
    </section>
    <!-- signin-email end -->
  </main>

  <!-- modal start -->
  <div class="modal fade loginSuccessModal modalBg" id="loginSuccess" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body text-center">
          <img src="<?= base_url('assets/travgo/assets/svg/check-green.svg'); ?>" alt="Check">
          <h3>You have logged in successfully</h3>
          <p class="mb-32">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
          <a href="../home.html" class="btn-primary">Continue</a>
        </div>
      </div>
    </div>
  </div>
  <!-- modal end -->