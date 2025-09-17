<!-- authentication start -->
<div class="hotel-auth hotel-auth-bg">
  <div class="auth-box">
    <div class="custom-container">
      <div class="row">
        <div class="col-12">
          <div class="auth-title">
            <h2>Verifikasi Akun</h2>
          </div>

          <form class="form-style-5" action="<?= base_url('authapp/verificationProcess'); ?>" method="post">
            <?= csrf_field(); ?>
            <input type="hidden" name="id_user" value="<?= $id_user; ?>">

            <?php if (session()->get('error')) { ?>
              <div class="alert alert-danger"><?= session()->get('error'); ?></div>
            <?php } ?>

            <div class="form-floating">
              <input
                type="number"
                class="form-control"
                id="verif"
                name="user_code"
                placeholder="Masukkan Nama Kamu" value="<?= old('user_code'); ?>" required />
              <label for="verif">Kode OTP</label>
            </div>
            <?php if (session()->get('errors.user_code')) { ?>
              <div class="text-danger"><?= session()->get('errors.user_code'); ?></div>
            <?php } ?>

            <button
              type="submit"
              class="btn btn-gradient btn-gradient-3 mt-3">Verifikasi</button>
            <label class="text-center d-block mt-3">
              <a href="<?= base_url('authapp/verification/' . $id_user); ?>" class="content-color fw-normal">Belum menerima kode otp? kirim ulang</a>
            </label>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- authentication end -->