<?php

use App\Models\Model_app;

$this->model_app = new Model_app;

foreach ($dt_wisata as $row) {
    $id_wisata = $row->id_wisata;
    $dt_tarifheader = $this->model_app->getTarifwisataStart($id_wisata);
    if (!empty($dt_tarifheader)) {
        foreach ($dt_tarifheader as $trf) {
            $tarif = $trf->nominal_tarif;
        }
    }

    if (!empty($tarif)) {
        $tarifwisata = number_to_currency($tarif, 'IDR', 'id_ID', 0);
        $namatarifwisata = 'Mulai Dari';
    } else {
        $tarifwisata = '';
        $namatarifwisata = '';
    }
?>


    <main class="details hotel-details mb-5">
        <!-- banner start -->
        <section class="banner position-relative">
            <img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->fotowisata); ?>" alt="Banner" class="w-100 img-fluid">

            <!-- title -->
            <div class="page-title">
                <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
                    <img src="<?= base_url('assets/travgo/assets/svg/arrow-left-black.svg'); ?>" alt="arrow">
                </button>
                <h3 class="main-title">Detail</h3>
            </div>
        </section>
        <!-- banner end -->

        <!-- details-body start -->
        <section class="details-body">
            <!-- details-title -->
            <section class="d-flex align-items-center gap-8 details-title">
                <div class="flex-grow">
                    <h3><?= $row->nama_wisata; ?></h3>
                    <ul class="d-flex align-items-center gap-8">
                        <li class="d-flex align-items-center gap-04">
                            <img src="<?= base_url('assets/travgo/assets/svg/map-marker.svg'); ?>" alt="icon">
                            <p><?= $row->lokasi_wisata; ?></p>
                        </li>

                        <li class="d-flex align-items-center gap-04">
                        </li>
                    </ul>
                    <ul class="d-flex align-items-center gap-8">
                        <li class="d-flex align-items-center gap-04">
                            <img style="width: 16px;" src="<?= base_url('assets/travgo/assets/svg/calendar.svg'); ?>" alt="icon">
                            <p><?= date('d M ', strtotime($row->tgl_event_mulai)); ?> - <?= date('d M Y', strtotime($row->tgl_event_selesai)); ?></p>
                        </li>

                        <li class="d-flex align-items-center gap-04">
                        </li>
                    </ul>
                </div>
                <!-- <span class="d-flex align-items-center justify-content-center rounded-full shrink-0">
                    <img src="<?= base_url('assets/travgo/assets/svg/heart-red-light.svg'); ?>" alt="">
                </span> -->
            </section>

            <!-- facilities -->
            <?php if (!empty($dt_fasilitas)) {
                $i = 1; ?>
                <section class="facilities pt-32 pb-16">
                    <!-- title -->
                    <div class="title d-flex align-items-center justify-content-between">
                        <h4 class="shrink-0">Fasilitas Umum</h4>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#serviceModal" class="shrink-0 d-inline-block">Lihat Semua</button>
                    </div>

                    <div class="grid gap-24">
                        <!-- item 1 -->
                        <?php foreach ($dt_fasilitas as $key => $fs) {
                            if ($key == 4) {
                                break;
                            } ?>
                            <div class="item text-center">
                                <div class="icon d-flex align-items-center justify-content-center rounded-full">
                                    <i class="<?= $fs->icon; ?>"></i>
                                </div>
                                <p><?= $fs->nama_fasilitas; ?></p>
                            </div>
                        <?php } ?>

                    </div>
                </section>
            <?php } ?>

            <!-- details-info -->
            <section class="details-info py-16">
                <div class="title">
                    <h4>Deskripsi</h4>
                </div>
                <p>
                    <?= $row->deskripsi_wisata; ?>
                </p>
            </section>

            <!-- location start -->
            <section class="details-location pt-16">
                <!-- title -->
                <div class="title">
                    <h4>Lokasi</h4>
                </div>

                <!-- map -->
                <div class="overflow-hidden radius-16 map">
                    <?= base64_decode($row->embedmaps); ?>
                </div>
            </section>
            <!-- location end -->
        </section>
        <!-- details-body end -->

        <!-- details-footer start -->

        <section class="details-footer d-flex align-items-center justify-content-center gap-8 w-100 mb-5">
            <?php if ($row->id_kategori == 2 && $row->id_kategori == 4) { ?>
                <?php if (!empty($dt_tarif)) { ?>
                    <?php foreach ($dt_tarif as $tr) { ?>
                        <?php if ($row->id_kategori == 2) { ?>
                            <p style="font-size: 15px;"><?= $tr->nama_tarif; ?> <?= number_to_currency($tr->nominal_tarif, 'IDR', 'id_ID', 0); ?></p>
                        <?php } else { ?>
                            <p><?= number_to_currency($tr->nominal_tarif, 'IDR', 'id_ID', 0); ?>/<span><?= $tr->nama_tarif; ?></span></p>
                        <?php } ?>
                <?php }
                } ?>
            <?php } ?>

            <?php
            $tanggal_sekarang = date('Y-m-d');
            if ($tanggal_sekarang >= $row->tgl_mulai_pendaftaran && $tanggal_sekarang <= $row->tgl_akhir_pendaftaran) {
            ?>
                <a href="<?= base_url('appuser/checkout/' . $row->id_wisata); ?>">Daftar Sekarang</a>
            <?php } else { ?>
                <span>Pendaftaran telah di tutup</span>
            <?php } ?>
        </section>

        <!-- details-footer end -->
    </main>

    <!-- service modal start -->
    <?php if (!empty($dt_fasilitas)) { ?>
        <div class="modal fade serviceModal bottomModal modalBg" id="serviceModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="modal-close rounded-full" data-bs-dismiss="modal" aria-label="Close">
                            <img src="<?= base_url('assets/travgo/assets/svg/close-black.svg'); ?>" alt="Close">
                        </button>
                        <h1 class="modal-title">Semua Fasilitas</h1>
                    </div>
                    <div class="modal-body">
                        <div class="facilities">
                            <div class="grid gap-24">
                                <?php foreach ($dt_fasilitas as $fs) { ?>
                                    <!-- item 1 -->
                                    <div class="item text-center">
                                        <div class="icon d-flex align-items-center justify-content-center rounded-full">
                                            <i class="<?= $fs->icon; ?>"></i>
                                        </div>
                                        <p><?= $fs->nama_fasilitas; ?></p>
                                    </div>
                                <?php } ?>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <!-- service modal end -->

<?php } ?>