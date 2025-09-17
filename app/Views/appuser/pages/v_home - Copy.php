     <!-- header Section Start -->
     <header class="header-style-4">
         <div class="custom-container">
             <div class="row">
                 <div class="col-6">
                     <div class="header-left">
                         <button
                             class="btn w-auto p-0 h-auto"
                             type="button"
                             data-bs-toggle="offcanvas"
                             data-bs-target="#sidebarMenu">
                             <i class="ri-align-left"></i>
                         </button>
                         <a href="<?= base_url('appuser'); ?>">
                             <img
                                 src="<?= base_url('assets/appuser/images/logo_cvi_less.png'); ?>"
                                 class="img-fluid"
                                 width="50px"
                                 alt="" />
                         </a>
                     </div>
                 </div>
                 <div class="col-6">

                 </div>
             </div>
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

     <!-- Hotel Name Section Start -->
     <section class="hotel-name-section section-t-space-2">
         <div class="title-2 px-15">
             <h4>Kategori </h4>
         </div>
         <div class="swiper hotel-search hotel-slider-4 px-15">
             <div class="swiper-wrapper">

                 <div class="swiper-slide">
                     <div class="hotel-box">
                         <a href="<?= base_url('appuser/homestaylist'); ?>" class="hotel-image">
                             <img
                                 src="<?= base_url('assets/appuser/images/hotel-booking/hotel-icon/home_stay.png'); ?>"
                                 class="img-fluid"
                                 alt="" loading="lazy" />
                         </a>
                         <h5>Homestay</h5>
                     </div>
                 </div>

                 <div class="swiper-slide">
                     <div class="hotel-box">
                         <a href="<?= base_url('appuser/tiketlist'); ?>" class="hotel-image">
                             <img
                                 src="<?= base_url('assets/appuser/images/hotel-booking/hotel-icon/atraksi_wisata.png'); ?>"
                                 class="img-fluid"
                                 alt="" loading="lazy" />
                         </a>
                         <h5>Atraksi Wisata</h5>
                     </div>
                 </div>

                 <div class="swiper-slide">
                     <div class="hotel-box">
                         <a href="<?= base_url('appuser/souvenirlist'); ?>" class="hotel-image">
                             <img
                                 src="<?= base_url('assets/appuser/images/hotel-booking/hotel-icon/souvenir.svg'); ?>"
                                 class="img-fluid"
                                 alt="" loading="lazy" />
                         </a>
                         <h5>Souvenir</h5>
                     </div>
                 </div>
                 <div class="swiper-slide">
                     <div class="hotel-box">
                         <a href="<?= base_url('appuser/wisatalist'); ?>" class="hotel-image">
                             <img
                                 src="<?= base_url('assets/appuser/images/hotel-booking/hotel-icon/paket_wisata.svg'); ?>"
                                 class="img-fluid"
                                 alt="" loading="lazy" />
                         </a>
                         <h5>Paket Wisata</h5>
                     </div>
                 </div>
             </div>
         </div>
     </section>
     <!-- Hotel Name Section End -->

     <!-- Destinations Hotel Start -->
     <section class="section-t-space-2 destinations-hotel-section">
         <div class="title-2 px-15">
             <h4>Rekomendasi Homestay </h4>
         </div>

         <div class="swiper view-slider destinations-box px-15">
             <div class="swiper-wrapper">
                 <?php foreach ($dt_homestay as $row) {
                        if ($row->aktif == 1) {
                            $wisataaktif = 'Buka';
                        } else {
                            $wisataaktif = 'Tutup';
                        }
                        if ($dt_wisata == 5) {
                            break;
                        }
                        $id_homestay = $row->id_wisata;
                        $idx_wisata['id_wisata'] = $row->id_wisata;

                        $dt_tarif = $model_app->getTarifwisataStart($id_homestay);
                        foreach ($dt_tarif as $trf) {
                            $tarifhomestay = $trf->nominal_tarif;
                        }
                    ?>
                     <div class="swiper-slide">
                         <div class="hotel-view-box">
                             <a href="<?php echo site_url('appuser/lihat/' . $row->id_wisata); ?>" class="view-image">
                                 <img
                                     src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>"
                                     class="img-fluid"
                                     alt="<?= $row->nama_wisata; ?>"
                                     loading="lazy" />
                             </a>
                             <div class="view-content">
                                 <h5 class="view-name"><?= $row->nama_wisata; ?></h5>
                                 <h5 class="view-properties"><?= number_to_currency($tarifhomestay, 'IDR', 'id_ID', 0); ?>/Malam/Kamar</h5>
                             </div>
                         </div>
                     </div>
                 <?php } ?>

             </div>
         </div>
     </section>
     <!-- Destinations Hotel End -->

     <!-- Offer Banner Start -->
     <section class="banner-section-2 section-t-space-2 swiper view-slider">
         <div class="swiper-wrapper">
             <?php foreach ($dt_headerpromo as $row) { ?>
                 <div class="swiper-slide" style="">
                     <div class="hotel-view-box">
                         <a href="#" class="view-image">
                             <img
                                 src="<?= base_url('home/banner/' . $row->filebanner); ?>"
                                 class="img-fluid"
                                 alt="#"
                                 loading="lazy" />
                         </a>
                     </div>
                 </div>
             <?php } ?>

         </div>
     </section>

     <!-- <section class="banner-section-2 section-t-space-2">
         <div class="custom-container">
             <div class="banner-box">
                 <img
                     src="<?= base_url('assets/appuser/images/hotel-booking/offer/1.png'); ?>"
                     class="banner-image"
                     alt="" />
                 <div class="banner-content p-top-left">
                     <div>
                         <h4 class="text-white">
                             Grab FLAT 15% OFF* on Hotels & Homestays!
                         </h4>
                         <p class="text-white">
                             And enjoy BIG savings on the stay of your dreams.
                         </p>
                         <h6 class="text-white">Use Code: <b>MMTAMEX</b></h6>
                     </div>
                 </div>
             </div>
         </div>
     </section> -->
     <!-- Offer Banner End -->

     <!-- Hotel Place Section Start -->
     <section class="hotel-place-section section-t-space-2 mb-5 pb-4">
         <div class="custom-container">
             <div class="title-2">
                 <h4>Rekomendasi Untuk Anda</h4>
             </div>

             <ul class="hotel-place-list">
                 <?php foreach ($dt_wisata as $row) {
                        if ($row->aktif == 1) {
                            $wisataaktif = 'Buka';
                        } else {
                            $wisataaktif = 'Tutup';
                        }
                        if ($dt_wisata == 5) {
                            break;
                        }
                        $id_wisata = $row->id_wisata;
                        $dt_tarif = $model_app->getTarifwisataStart($id_wisata);
                        foreach ($dt_tarif as $trf) {
                            $tarifwisata = $trf->nominal_tarif;
                            $namatarifwisata = $trf->nama_tarif;
                        }
                    ?>

                     <li>
                         <div class="hotel-place-box">
                             <a href="<?php echo site_url('appuser/lihat/' . $row->id_wisata); ?>" class="hotel-image">
                                 <img
                                     src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>"
                                     class="img-fluid"
                                     alt="" loading="lazy" />
                             </a>
                             <div class="hotel-details">
                                 <a href="<?php echo site_url('appuser/lihat/' . $row->id_wisata); ?>">
                                     <h5><?= $row->nama_wisata; ?></h5>
                                 </a>
                                 <h6>
                                     <i class="ri-map-pin-line"></i> <?= mb_strimwidth($row->lokasi_wisata, 0, 20, "..."); ?>
                                 </h6>
                                 <div class="rating rating-2">
                                     <h6><?php if (!empty($tarifwisata)) {
                                                echo number_to_currency($tarifwisata, 'IDR', 'id_ID', 0);
                                            } ?>
                                    </h6>
                                 </div>
                                 <a href="<?php echo site_url('appuser/lihat/' . $row->id_wisata); ?>" class="btn price-button">Lihat</a>
                             </div>
                         </div>
                     </li>

                 <?php } ?>

             </ul>
         </div>
     </section>
     <!-- Hotel Place Section End -->