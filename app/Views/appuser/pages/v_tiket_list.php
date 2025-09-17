<?php

use App\Models\Model_app;

$this->model_app = new Model_app; ?>

<!-- header Section Start -->
<header class="header-style-4 py-0">
    <div class="top-header px-15">
        <div class="left-header">
            <a href="<?= base_url('appuser'); ?>">
                <i class="ri-arrow-left-s-line"></i>
            </a>
            <ul class="name-date">
                <li>Pilihan Atraksi Wisata</li>
            </ul>
        </div>

        <a href="#filter-button" class="right-header" data-bs-toggle="offcanvas">
            <i class="ri-search-line"></i>
            <h5>Cari</h5>
        </a>
    </div>

</header>
<!-- header Section End -->

<!-- Mobile Menu Section Start -->
<div class="mobile-style-4">
    <ul>
        <li class="<?= (isset($tiket)) ? $tiket : ''; ?>">
            <a href=" <?= base_url('appuser/tiketlist'); ?>" class="mobile-box">
                <i class="ri-coupon-2-line"></i>
                <h6 class="title-color">Tiket</h6>
            </a>
        </li>

        <li class="<?= (isset($wisata)) ? $wisata : ''; ?>">
            <a href="<?= base_url('appuser/wisatalist'); ?>" class="mobile-box">
                <i class="ri-tree-line"></i>
                <h6 class="title-color">Wisata</h6>
            </a>
        </li>

        <li class="<?= (isset($home)) ? $home : ''; ?>">
            <a href="<?= base_url('appuser'); ?>" class="mobile-box">
                <i class="ri-home-5-line"></i>
                <h6 class="title-color">Home</h6>
            </a>
        </li>

        <li class="<?= (isset($homestay)) ? $homestay : ''; ?>">
            <a href="<?= base_url('appuser/homestaylist'); ?>" class="mobile-box">
                <i class="ri-home-9-line"></i>
                <h6 class="title-color">Homestay</h6>
            </a>
        </li>

        <li class="<?= (isset($souvenir)) ? $souvenir : ''; ?>">
            <a href="<?= base_url('appuser/souvenirlist'); ?>" class="mobile-box">
                <i class="ri-gift-line"></i>
                <h6 class="title-color">Souvenir</h6>
            </a>
        </li>
    </ul>
</div>
<!-- Mobile Menu Section End -->

<!-- Hotel Category Section Start -->
<section class="section-t-space-2 my-5">
    <div class="custom-container mb-5 mt-3">
        <div class="title-2 title-2-sm">
            <h4 class="title-color h3 "><?= $num; ?> Results Found</h4>
        </div>

        <div id="result"></div>
        <ul class="hotel-category-list mb-3" id="list">
            <?php foreach ($dt_wisata as $row) {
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

                <li>
                    <a href="<?php echo site_url('appuser/lihat/' . $row->id_wisata); ?>" class="category-box">
                        <div class="category-image">
                            <img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" class="img-fluid" alt="">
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
        <?php if (isset($pagination)) { ?>
            <?= $pagination; ?>
        <?php } ?>
    </div>
</section>
<!-- Hotel Category Section End -->


<!-- Sort Offcanvas Start -->
<div class="offcanvas filter-button offcanvas-bottom theme-bottom-offcanvas" tabindex="-1" id="filter-button">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Cari sesuatu? </h5>
    </div>
    <div class="offcanvas-body">
        <div class="filter-box-list">
            <div class="form-floating mb-5">
                <input type="text" class="form-control" id="searchData" placeholder="Ketikkan disini*" min="4">
                <label for="fName">Ketik disini</label>
            </div>

        </div>
    </div>
</div>
<!-- Sort Offcanvas End -->

<script>
    jQuery(function($) {

        $('#searchData').on('input', function() {
            var search = $('#searchData').val();
            if (search.length == 0) {
                $("#result").empty();
                $("#list").show();
                $("#pagination").show();
            }
        });

        var previousSearch = '';

        setInterval(function() {
            var search = $('#searchData').val();
            if (search.length > 4 && search !== previousSearch) {
                previousSearch = search; // Update previous search term
                $.ajax({
                    url: "<?php echo base_url('appuser/get_wisata'); ?>",
                    type: 'GET',
                    data: {
                        'search': search,
                        'kategori': 1,
                    },
                    success: function(data) {
                        $("#result").html(data);
                        $("#list").hide();
                        $("#pagination").hide();
                    },
                    error: function(e) {
                        alert('Data Tidak Ditemukan');
                    }
                });
            }
        }, 3000);

        $('#searchData').on('keydown', function(e) {
            if (e.keyCode === 13) {
                var search = $(this).val();
                if (search.length > 4) {
                    $.ajax({
                        url: "<?php echo base_url('appuser/get_wisata'); ?>",
                        type: 'GET',
                        data: {
                            'search': search,
                            'kategori': 1,
                        },
                        success: function(data) {
                            $("#result").html(data);
                            $("#list").hide();
                            $("#pagination").hide();
                        },
                        error: function(e) {
                            alert('Data Tidak Ditemukan');
                        }
                    });
                } else {
                    alert('Harap isi minimal 5 karakter untuk pencarian');
                }
            }
        });

    });
</script>