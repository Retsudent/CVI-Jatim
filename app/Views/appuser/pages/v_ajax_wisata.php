<?php

use App\Models\Model_app;

$this->model_app = new Model_app;

if (isset($dt_tiket)) { ?>
    <ul class="hotel-category-list mb-3">
        <?php foreach ($dt_tiket as $row) {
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

            $dt_fasilitas = $this->model_app->getFasilitasWisata($id_wisata);
            $jumlahFasilitas = 0;
            foreach ($dt_fasilitas as $fasilitas) {
                $jumlahFasilitas++;
            }

            if (!empty($tarif)) {
                $tarifwisata = number_to_currency($tarif, 'IDR', 'id_ID', 0);
                $namatarifwisata = 'Malam/Kamar';
            } else {
                $tarifwisata = '';
                $namatarifwisata = '';
            } ?>
            <li>
                <a href="<?php echo site_url('appuser/lihat/' . $row->id_wisata); ?>" class="category-box">
                    <div class="category-image">
                        <img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" class="img-fluid" alt="">
                        <?php if ($row->id_kategori == 2) { ?>
                            <div class="rating-hotel">
                                <i class="ri-building-line" style="color: black;"></i>
                                <h6>+<?= $jumlahFasilitas; ?></h6>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="category-content">
                        <h5 class="name"><?= $row->nama_wisata; ?></h5>
                        <h6><i class="ri-map-pin-line"></i> <?= $row->lokasi_wisata; ?></h6>
                        <h5 class="price"><?= $tarifwisata; ?> <?= $namatarifwisata; ?></h5>
                    </div>
                </a>
            </li>
        <?php } ?>
    </ul>

<?php } else { ?>
    <div class="row justify-content-center">
        <div class="col-xl-4 col-lg-6 col-sm-6 filter-item hightTolow">
            <i class="fa fa-search mr-3"></i>
            Data Tidak Ditemukan
        </div>
    </div>
<?php } ?>