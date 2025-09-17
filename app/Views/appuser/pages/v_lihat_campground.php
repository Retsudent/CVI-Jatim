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
        $namatarifwisata = 'Malam/Kamar';
    } else {
        $tarifwisata = '';
        $namatarifwisata = '';
    }

?>

    <main class="details hotel-details mb-5">
        <!-- banner start -->
        <section class="banner position-relative">
            <!-- <img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="Banner" class="w-100 img-fluid"> -->

            <div class="splide" id="real-image-slider">
                <div class="splide__track">
                    <ul class="splide__list">
                        <li class="splide__slide"><img class="img-fluid w-100 overflow-hidden radius-8" src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="Beach"></li>

                        <?php foreach ($dt_foto as $ft) { ?>
                            <li class="splide__slide"><img class="img-fluid w-100 overflow-hidden radius-8" src="<?= site_url('home/foto?id=' . $ft->id_wisata . '&foto=' . $ft->nama_foto); ?>" alt="Mountain"></li>
                        <?php } ?>

                    </ul>
                </div>

            </div>

            <!-- title -->
            <div class="page-title">
                <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
                    <img src="<?= base_url(relativePath: 'assets/travgo/assets/svg/arrow-left-black.svg'); ?>" alt="arrow">
                </button>
            </div>
        </section>
        <!-- banner end -->

        <!-- details-body start -->
        <section class="details-body">
            <!-- details-title -->
            <section class="d-flex align-items-center gap-8 details-title">
                <div class="flex-grow">
                    <h3><?= $row->nama_wisata; ?></h3>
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
            <section class="details-info pt-16">
                <div class="title">
                    <h4>Deskripsi</h4>
                    <p>
                        <?= $row->deskripsi_wisata; ?>
                    </p>
                </div>
            </section>

            <section class="details-location mt-3">
                <!-- title -->
                <div class="title">
                    <h4>Lokasi</h4>
                </div>

                <!-- map -->
                <div class="overflow-hidden radius-16 map">
                    <?= base64_decode($row->embedmaps); ?>
                </div>
            </section>

            <!-- location start -->
            <section class="details-location mt-3">
                <!-- title -->
                <div class="title">
                    <h4>Tiket Masuk</h4>
                    <p class="fw-bold">
                        <?= $tarifwisata; ?>
                    </p>
                </div>

            </section>
            <!-- location end -->
        </section>
        <!-- details-body end -->

        <!-- details-footer start -->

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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Splide('#real-image-slider', {
            type: 'loop',
            perPage: 1,
            autoplay: true,
            interval: 5000, // 5 detik
            pauseOnHover: true,
            pauseOnFocus: true,
            arrows: false, // tampilkan tombol panah next/prev
            pagination: true, // tampilkan indikator bulat di bawah
        }).mount();
    });
</script>

<style>
    .limit-2-lines {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        /* batas 2 baris */
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>