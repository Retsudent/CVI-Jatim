<?php

use App\Models\Model_app;

$this->model_app = new Model_app;

if (isset($dt_tiket)) { ?>
    <div class="row justify-content-center">
        <?php
        foreach ($dt_tiket as $row) {

            if ($row->aktif == 1) {
                $wisataaktif = 'Buka';
            } else {
                $wisataaktif = 'Tutup';
            }
            $id_wisata = $row->id_wisata;
            $dt_tarif = $this->model_app->getTarifwisataStart($id_wisata);
            if (!empty($dt_tarif)) {
                foreach ($dt_tarif as $trf) {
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
            <div class="col-xl-4 col-lg-6 col-sm-6 filter-item hightTolow">
                <div class="package-style1">
                    <div class="package-img destination-style1">
                        <a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>">
                            <img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="<?= $row->nama_wisata; ?>" loading="lazy">
                        </a>
                        <span class="destination-price"><?= $wisataaktif; ?></span>
                    </div>
                    <div class="package-content">
                        <h3 class="package-title"><a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>"><?= $row->nama_wisata; ?></a></h3>
                        <p class="package-text" style="text-overflow: ellipsis; width: 320px; white-space: nowrap; overflow:hidden;"><?= $row->lokasi_wisata; ?></p>
                        <div class="package-meta"></div>
                        <div class="package-footer">
                            <a class="tab-text"><?= $namatarifwisata; ?></a>
                            <span class="package-price"><?= $tarifwisata; ?></span>
                            <a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>" class="vs-btn style4">Lihat</a>
                        </div>
                    </div>
                </div>
            </div>

        <?php } ?>
    </div>
<?php } else { ?>
    <div class="row justify-content-center">
        <div class="col-xl-4 col-lg-6 col-sm-6 filter-item hightTolow">
            <i class="fa fa-search mr-3"></i>
            Data Tidak Ditemukan
        </div>
    </div>
<?php } ?>