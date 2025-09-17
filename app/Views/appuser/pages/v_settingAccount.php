<!-- header Section Start -->
<header class="header-style-4 py-0">
    <div class="top-header px-15 position-relative">
        <div class="left-header">
            <a href="<?= base_url('appuser'); ?>">
                <i class="ri-arrow-left-s-line"></i>
            </a>
            <ul class="name-date">
                <li>Personal Profile</li>
            </ul>
        </div>

    </div>
</header>
<!-- header Section End -->

<!-- Edit Profile Start -->
<section class="section-t-space edit-profile-section">
    <div class="custom-container">
        <div class="row">
            <div class="col-12">
                <div class="edit-image">
                    <div class="profile-pic">
                        <img
                            src="<?= base_url('assets/appuser/images/user_default.png'); ?>"
                            id="output"
                            alt="" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Edit Profile End -->

<!-- Personal Detail Start -->
<section>
    <?php if (session()->get('success')) { ?>
        <div class="alert alert-success mt-2 mx-3"><?= session()->get('success'); ?></div>
    <?php } ?>

    <div class="custom-container mb-5">
        <div class="title-2">
            <h5>Umum</h5>
        </div>

        <form class="form-style-5" action="<?= base_url('appuser/processSettingAccount'); ?>" method="post">
            <?= csrf_field(); ?>
            <input type="hidden" name="id_user" value="<?= $row_user->id_user; ?>">
            <div class="row g-3">
                <div class="col-12">
                    <div class="form-floating">
                        <input
                            type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            placeholder="Full Name"
                            value="<?= $row_user->nama; ?>" required />
                        <label for="name">Full Name</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <input
                            type="text"
                            class="form-control"
                            id="telp"
                            name="telp"
                            placeholder="Nomor Telephone"
                            value="<?= $row_user->telp; ?>" readonly required />
                        <label for="telp">Nomor Telephone</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="Email"
                            value="<?= $row_user->email; ?>" required />
                        <label for="email">Email</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="secret"
                            placeholder="*******" />
                        <label for="password">Password</label>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-gradient btn-gradient-3 continue-button">
                        Simpan
                    </button>
                </div>

            </div>
        </form>
    </div>
</section>
<!-- Personal Detail End -->