<?php

use App\Models\Model_app;
use Carbon\Carbon;

$this->model_app = new Model_app;
$this->carbon = new Carbon;

foreach ($dt_tiket as $row) {
    $idx = $row->idx_tiket;
    $status_bayar = $row->status_bayar;

    $datecheckin = Carbon::parse($row->tgl_tiket)->locale('id');
    $datecheckin->settings(['formatFunction' => 'translatedFormat']);
    $checkin = $datecheckin->format('l, j F Y');
?>
    <header class="header-style-4 py-0">
        <div class="top-header px-15 position-relative">
            <div class="left-header">
                <div>
                    <h4>Detail Pembayaran</h4>
                </div>
            </div>
        </div>
    </header>
    <!-- header Section End -->

    <!-- Success Icon Start -->
    <!-- <div class="success-icon-section">
        <img
            src="<?= base_url('assets/appuser/images/hotel-booking/error.gif'); ?>"
            class="img-fluid"
            alt="" />
    </div> -->
    <!-- Success Icon End -->

    <!-- Payment Successfull Section Start -->
    <section class="payment-success-section section-t-space-2">
        <div class="custom-container">
            <?php
            $datenow = date('Y-m-d H:i:s');
            if ($row->status_bayar == 0) {
                if ($row->exp_billing > $datenow) { ?>
                    <input type="hidden" id="idx" value="<?= $row->idx_tiket; ?>">
                    <div class="title-2 text-center d-block">
                        <h3>Berikut detail pembayaran kamu ya..</h3>
                    </div>
                    <ul class="success-payment-list">
                        <li>
                            <h5>Nama <?= $row->nama_kategori; ?></h5>
                            <h6><?= $row->nama_wisata; ?></h6>
                        </li>
                        <li>
                            <h5>Nama Pemesan</h5>
                            <h6><?= $row->customer; ?></h6>
                        </li>
                        <li>
                            <h5>Nomor WhatsApp</h5>
                            <h6><?= $row->telpcustomer; ?></h6>
                        </li>
                        <li>
                            <h5>Email</h5>
                            <h6><?= $row->emailcustomer; ?></h6>
                        </li>
                        <?php if ($row->id_kategori == 2) {
                            $datecheckout = Carbon::parse($row->tgl_tiketout)->locale('id');
                            $datecheckout->settings(['formatFunction' => 'translatedFormat']);
                            $checkout = $datecheckout->format('l, j F Y');
                        ?>
                            <li>
                                <h5>Tanggal Menginap</h5>
                                <h6><b><?= $checkin; ?> </b></h6>
                            </li>
                            <li>
                                <h5>Selesai Menginap</h5>
                                <h6><b><?= $checkout; ?></b></h6>
                            </li>
                        <?php } else { ?>
                            <li>
                                <h5>Tanggal Kunjungan</h5>
                                <h6><b><?= $checkin; ?> </b></h6>
                            </li>
                        <?php } ?>

                        <li>
                            <h5>Order Total</h5>
                            <h6><b><?= number_to_currency($row->amount_tiket, 'IDR', 'id_ID', 0); ?></b></h6>
                        </li>

                        <li>
                            <h5>Batas Pembayaran</h5>
                            <h6><b><?= date('d F Y H:i:s', strtotime($row->exp_billing)); ?></b></h6>
                        </li>

                    </ul>

                    <div class="text-center mt-3">
                        <img src="<?= site_url('home/qrcode?jns=qris&tgl=' . $row->tgl_tiket . '&name=' . $row->idx_tiket . '.png'); ?>">
                    </div>

                    <a href="<?= base_url('appuser/downloadQrcode/' . $idx); ?>" class="btn btn-gradient btn-gradient-outline mt-4">Download Qrcode</a>
                    <a href="<?= base_url('appuser/checkoutstatus/' . $row->idx_tiket); ?>" class="btn btn-gradient btn-gradient-3 mt-4">Cek Status</a>
                <?php } else { ?>
                    <div class="success-icon-section">
                        <img
                            src="<?= base_url('assets/appuser/images/hotel-booking/error.gif'); ?>"
                            class="img-fluid"
                            alt="" />
                    </div>

                    <div class="title-2 text-center d-block">
                        <h3>Pembayaran Gagal</h3>
                        <h4>Pembayaran gagal, coba ulangi pesanan kamu kembali dan tetap semangat.</h4>
                    </div>

                <?php }
            } else if ($row->status_bayar == 1) { ?>

                <div class="success-icon-section">
                    <img
                        src="<?= base_url('assets/appuser/images/hotel-booking/success.gif'); ?>"
                        class="img-fluid"
                        alt="" />
                </div>

                <div class="title-2 text-center d-block">
                    <h3>Pembayaran Berhasil</h3>
                    <h4>Terimakasih telah berbelanja di Desa Wisata Kare Kabupaten Madiun</h4>
                </div>

            <?php } ?>
        </div>
    </section>
    <!-- Payment Successfull Section End -->

    <!-- space box start -->
    <div class="spacing-box"></div>
    <!-- space box end -->

    <?php if ($status_bayar    == 0) { ?>
        <script>
            jQuery(function($) {
                setInterval(function() {
                    var idx = $("#idx").val();
                    $.ajax({
                        url: "<?php echo base_url('home/cekpembayaran'); ?>",
                        type: 'GET',
                        data: {
                            'id': idx,
                        },
                        success: function(data) {
                            var json = JSON.parse(data);
                            if (json[0].status_bayar == 1) {
                                window.location.href = '<?php echo base_url('home/checkoutstatus/' . $row->idx_tiket) ?>';
                            }
                        }
                    });
                }, 10000);
            });
        </script>
    <?php } ?>

<?php } ?>