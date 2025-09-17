<?php

use App\Models\Model_app;

$this->model_app = new Model_app;



?>
<main class="explore wishlist">
    <!-- page-title -->
    <div class="page-title">
        <h3 class="main-title">List</h3>
    </div>

    <!-- all-place start -->
    <section class="all-place">
        <div class="grid">
            <!-- item-1 -->
            <?php foreach ($dt_wisata as $row) {
                $dt_tarif = $this->model_app->getTarifwisataStart($row->id_wisata);
                foreach ($dt_tarif as $trf) {
                    $tarifwisata = $trf->nominal_tarif;
                    $namatarifwisata = $trf->nama_tarif;
                }
            ?>
                <div class="place-card">
                    <?php if ($row->id_kategori == 1) {
                        $url = "lihat_event";
                    } elseif ($row->id_kategori == 4) {
                        $url = "lihat_merchandise";
                    } elseif ($row->id_kategori == 2) {
                        $url = "lihat_campground";
                    } ?>
                    <a href="<?= base_url('appuser/' . $url . '/' . $row->id_wisata); ?>">
                        <div class="image position-relative">
                            <img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="desert" class="img-fluid w-100 overflow-hidden radius-8">
                        </div>
                        <div class="content">
                            <h4><?= $row->nama_wisata; ?></h4>
                            <?php if ($row->lokasi_wisata !== '') { ?>
                                <p class="d-flex align-items-center gap-04 location">
                                    <img src="<?= base_url(relativePath: 'assets/travgo/assets/svg/map-marker.svg'); ?>" alt="icon">
                                    <?= $row->lokasi_wisata; ?>
                                </p>
                            <?php } ?>
                            <?php if ($row->tgl_event_mulai !== '0000-00-00' && $row->tgl_event_selesai !== '0000-00-00' && $row->id_kategori == 1) { ?>
                                <p class="d-flex align-items-center gap-04 location">
                                    <img style="width: 16px;" src="<?= base_url('assets/travgo/assets/svg/calendar.svg'); ?>" alt="icon">
                                    <?= date('d M ', strtotime($row->tgl_event_mulai)); ?> - <?= date('d M Y', strtotime($row->tgl_event_selesai)); ?>
                                </p>
                            <?php } ?>

                            <?php if ($row->id_kategori == 2) { ?>
                                <?php
                                $dt_fasilitas = $this->model_app->getFasilitasWisata($row->id_wisata);
                                if (!empty($dt_fasilitas)) {
                                    foreach ($dt_fasilitas as $key => $fs) {
                                        if ($key == 5) {
                                            break;
                                        } ?>
                                        <i class="<?= $fs->icon; ?> me-1" style="color: gray;"></i>
                                <?php }
                                } ?>
                            <?php } ?>

                            <?php if ($row->id_kategori != 1) { ?>
                                <div class="price d-flex align-items-center justify-content-between">
                                    <h3><?= number_to_currency($tarifwisata, 'IDR', 'id_ID', 0); ?></h3>
                                </div>
                            <?php } ?>
                        </div>
                    </a>
                </div>
            <?php } ?>

        </div>

        <?php if ($row->id_kategori == 2) { ?>
            <?= (isset($pagination)) ? $pagination : ''; ?>
        <?php } ?>
    </section>
    <!-- all-place end -->
</main>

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
                        'kategori': 2,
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
                            'kategori': 2,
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