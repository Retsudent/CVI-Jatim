<?php foreach ($dt_tiket as $row) { ?>
    <main class="booking-main book-hotel">
        <!-- page-title -->
        <div class="page-title">
            <button
                type="button"
                class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
                <img src="<?= base_url('assets/travgo/assets/svg/arrow-left-black.svg'); ?>" alt="arrow" />
            </button>
            <h3 class="main-title">Pendaftaran Berhasil</h3>
        </div>

        <?php if ($row->status_bayar == 1) { ?>
            <section class="customer-info px-24 pb-12">
                <div class="title mb-16 mb-5">
                    <h4>Terimakasih telah Berpartisipasi.</h4>
                </div>

                <div class="text-center">
                    <img
                        src="<?= base_url('assets/travgo/assets/images/booking/thumsup.png'); ?>"
                        class="img-fluid"
                        alt="" />
                </div>

                <div class="pay-btn mt-64 mb-5">
                    <a href="<?= base_url(''); ?>" class="btn-primary">Kembali</a>
                </div>

            </section>

        <?php } ?>

    </main>


<?php } ?>