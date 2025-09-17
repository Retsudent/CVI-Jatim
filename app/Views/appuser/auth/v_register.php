<!-- authentication start -->
<div class="hotel-auth hotel-auth-bg">
  <div class="auth-box">
    <div class="custom-container">
      <div class="row">
        <div class="col-12">
          <div class="auth-title">
            <h2>Daftar Akun</h2>
          </div>

          <form class="form-style-5" action="<?= base_url('authapp/registerProcess'); ?>" method="post">
            <?= csrf_field(); ?>
            <div class="form-floating">
              <input
                type="text"
                class="form-control"
                id="name"
                name="user_name"
                placeholder="Masukkan Nama Kamu" value="<?= old('user_name'); ?>" required />
              <label for="name">Nama</label>
            </div>
            <?php if (session()->get('errors.user_name')) { ?>
              <div class="text-danger"><?= $session()->get('errors.user_name'); ?></div>
            <?php } ?>

            <div class="form-floating mt-3">
              <input
                type="text"
                class="form-control"
                id="telp"
                name="user_telp"
                placeholder="Masukkan Nomor Telephone"
                value="<?= old('user_telp'); ?>"
                oninput="validatePhoneNumber(this)"
                required />
              <label for="telp">Nomor Telephone</label>
            </div>
            <?php if (session()->get('errors.user_telp')) { ?>
              <div class="text-danger"><?= session()->get('errors.user_telp'); ?></div>
            <?php } ?>

            <span class="text-muted ">Pastikan nomor telephone aktif!</span>
            <div class="form-floating mt-3">
              <input
                type="email"
                class="form-control"
                id="email"
                name="user_email"
                placeholder="Masukkan email kamu" value="<?= old('user_email'); ?>" required />
              <label for="email">Email</label>
            </div>
            <?php if (session()->get('errors.user_email')) { ?>
              <div class="text-danger"><?= session()->get('errors.user_email'); ?></div>
            <?php } ?>

            <div class="form-floating mt-4">
              <input
                type="password"
                class="form-control"
                id="password"
                name="user_password"
                placeholder="Password" value="<?= old('user_password'); ?>" required />
              <label for="password">Password</label>
            </div>
            <?php if (session()->get('errors.user_password')) { ?>
              <div class="text-danger"><?= session()->get('errors.user_password'); ?></div>
            <?php } ?>

            <button
              type="submit"
              class="btn btn-gradient btn-gradient-3 mt-3">Daftar</button>
            <label class="text-center d-block mt-3">
              <a href="<?= base_url('authapp/login'); ?>" class="content-color fw-normal">Sudah punya akun? Login</a>
            </label>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- authentication end -->

<script>
  function validatePhoneNumber(input) {
    let value = input.value;

    // Jika angka pertama adalah "0", ubah menjadi "62"
    if (value.startsWith("0")) {
      input.value = "62" + value.substring(1);
    }

    // Kosongkan pesan validasi saat input diperbaiki
    input.setCustomValidity('');
  }
</script>