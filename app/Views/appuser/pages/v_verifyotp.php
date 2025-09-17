<?php foreach ($dt_tiket as $row) { ?>

    <main class="booking-main book-hotel">
        <!-- page-title -->
        <div class="page-title">
            <button
                type="button"
                class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
                <img src="<?= base_url('assets/travgo/assets/svg/arrow-left-black.svg'); ?>" alt="arrow" />
            </button>
            <h3 class="main-title">Verifikasi Nomor WhatsApp</h3>
        </div>

        <div class="details-body">
            <form action="<?php echo base_url('appuser/prosesverifyotp/' . $row->idx_tiket); ?>" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="idx" value="<?= $row->idx_tiket; ?>">

                <!-- search start -->
                <section class="search pt-12">
                    <!-- title -->
                    <div class="row">
                        <div class="col-3">
                            <div class="mb-2">
                                <label
                                    for="hcindate"
                                    class="w-100 d-flex align-items-center gap-8 radius-24">
                                    <input
                                        type="number"
                                        id="otp_1"
                                        name="otp_1"
                                        class="input-field"
                                        placeholder="*"
                                        onKeyPress="if(this.value.length==1) return false;"
                                        oninput="setCustomValidity('');
                                        moveToNext(this, 'otp_2')"
                                        oninvalid="this.setCustomValidity('Data tidak boleh kosong')"
                                        onkeydown="moveToPrev(event, this, 'otp_1')"
                                        required />
                                </label>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="mb-2">
                                <label
                                    for="hcindate"
                                    class="w-100 d-flex align-items-center gap-8 radius-24">
                                    <input
                                        type="number"
                                        id="otp_2"
                                        name="otp_2"
                                        class="input-field"
                                        placeholder="*"
                                        onKeyPress="if(this.value.length==1) return false;"
                                        oninput="setCustomValidity('');
                                        moveToNext(this, 'otp_3')"
                                        oninvalid="this.setCustomValidity('Data tidak boleh kosong')"
                                        onkeydown="moveToPrev(event, this, 'otp_1')"
                                        required />
                                </label>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="mb-2">
                                <label
                                    for="hcindate"
                                    class="w-100 d-flex align-items-center gap-8 radius-24">
                                    <input
                                        type="number"
                                        id="otp_3"
                                        name="otp_3"
                                        class="input-field"
                                        placeholder="*"
                                        onKeyPress="if(this.value.length==1) return false;"
                                        oninput="setCustomValidity('');
                                        moveToNext(this, 'otp_4')"
                                        oninvalid="this.setCustomValidity('Data tidak boleh kosong')"
                                        onkeydown="moveToPrev(event, this, 'otp_2')"
                                        required />
                                </label>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="mb-2">
                                <label
                                    for="hcindate"
                                    class="w-100 d-flex align-items-center gap-8 radius-24">
                                    <input
                                        type="number"
                                        id="otp_4"
                                        name="otp_4"
                                        class="input-field"
                                        placeholder="*"
                                        onKeyPress="if(this.value.length==1) return false;"
                                        oninput="setCustomValidity('');
                                        moveToNext(this, 'otp_4')"
                                        oninvalid="this.setCustomValidity('Data tidak boleh kosong')"
                                        onkeydown="moveToPrev(event, this, 'otp_3')"
                                        required />
                                </label>
                            </div>
                        </div>

                    </div>

                </section>
                <!-- search end -->

                <!-- pay-btn start -->
                <div class="pay-btn mt-64 mb-5">
                    <button type="submit" class="btn-primary">Continue</button>
                </div>
            </form>
        </div>

    </main>



    <!-- <form class="form-style-5" action="<?php echo base_url('appuser/prosesverifyotp/' . $row->idx_tiket); ?>" method="post">
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
        <input type="hidden" name="idx" value="<?= $row->idx_tiket; ?>">
        <section class="review-hotel-section section-t-space-2">
            <div class="custom-container">

                <div class="row">
                    <div class="col-12 text-center">
                        <h2 class="h4">Kode OTP</h2>
                        <p class="sec-text">Masukkan Kode OTP yang udah dikirim melalui nomor WhatsApp kamu ya..<br><span style="color: rgba(var(--theme-color), 1);"><?= $row->telpcustomer; ?></span></p>
                    </div>
                </div>

                <div class="row mb-5">
                    <div class="form-group col-3">
                        <label for="otp_1" class="sr-only">*</label>
                        <input onKeyPress="if(this.value.length==1) return false;" style="padding: 0 5px 0 7px; text-align:center; padding-right: 7px; font-size: 25px;" type="number" class="form-control" placeholder="*" name="otp_1" id="otp_1" required oninput="setCustomValidity(''); moveToNext(this, 'otp_2')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')" onkeydown="moveToPrev(event, this, 'otp_1')">
                    </div>
                    <div class="form-group col-3">
                        <label for="otp_2" class="sr-only">*</label>
                        <input onKeyPress="if(this.value.length==1) return false;" style="padding: 0 5px 0 7px; text-align:center; padding-right: 7px; font-size: 25px;" type="number" class="form-control" placeholder="*" name="otp_2" id="otp_2" required oninput="setCustomValidity(''); moveToNext(this, 'otp_3')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')" onkeydown="moveToPrev(event, this, 'otp_1')">
                    </div>
                    <div class="form-group col-3">
                        <label for="otp_3" class="sr-only">*</label>
                        <input onKeyPress="if(this.value.length==1) return false;" style="padding: 0 5px 0 7px; text-align:center; padding-right: 7px; font-size: 25px;" type="number" class="form-control" placeholder="*" name="otp_3" id="otp_3" required oninput="setCustomValidity(''); moveToNext(this, 'otp_4')" oninvalid="this.setCustomValidity('Data tidak boleh kosong')" onkeydown="moveToPrev(event, this, 'otp_2')">
                    </div>
                    <div class="form-group col-3">
                        <label for="otp_4" class="sr-only">*</label>
                        <input onKeyPress="if(this.value.length==1) return false;" style="padding: 0 5px 0 7px; text-align:center; padding-right: 7px; font-size: 25px;" type="number" class="form-control" placeholder="*" name="otp_4" id="otp_4" required oninput="setCustomValidity('');" oninvalid="this.setCustomValidity('Data tidak boleh kosong')" onkeydown="moveToPrev(event, this, 'otp_3')">
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 text-center">
                        <p class="sec-subtitle" style="text-align:right;">Tidak menerima Kode OTP ?<a href="#"> Kirim Ulang</a></p>
                    </div>
                </div>


            </div>
        </section>

        <div class="review-bottom-box">
            <button type="submit" class="btn btn-gradient btn-gradient-3 continue-button">Verifikasi Kode</button>
        </div>
    </form> -->

<?php } ?>

<script>
    function moveToNext(current, nextFieldID) {
        if (current.value.length === 1) {
            document.getElementById(nextFieldID).focus();
        }
    }

    function moveToPrev(event, current, prevFieldID) {
        if (event.key === "Backspace" && current.value.length === 0) {
            document.getElementById(prevFieldID).focus();
        }
    }
</script>