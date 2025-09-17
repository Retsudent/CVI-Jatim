<main class="home">
  <!-- menu, side-menu start -->
  <section class="wrapper dz-mode">
    <!-- menu -->
    <div class="menu">
      <div class="appHeader">
        <div class="pageTitle text-center">
          <img style="width: 60%;" src="<?= base_url('assets/travgo/assets/images/home/logo_header.png'); ?>" alt="logo" class="logo">
        </div>
      </div>
    </div>
    <div class="m-menu__overlay"></div>
    <!-- main menu -->

    <!-- end main menu -->
  </section>
  <!-- menu, side-menu end -->

  <!-- slider start -->
  <div class="splide" id="real-image-slider">
    <div class="splide__track">
      <ul class="splide__list">
        <li class="splide__slide"><img class="img-fluid w-100 overflow-hidden radius-8" src="<?= base_url('assets/travgo/assets/images/home/slide-1.png'); ?>" alt="Beach"></li>
        <li class="splide__slide"><img class="img-fluid w-100 overflow-hidden radius-8" src="<?= base_url('assets/travgo/assets/images/home/slide-2.png'); ?>" alt="Mountain"></li>
        <li class="splide__slide"><img class="img-fluid w-100 overflow-hidden radius-8" src="<?= base_url('assets/travgo/assets/images/home/slide-3.png'); ?>" alt="Sea"></li>
        <li class="splide__slide"><img class="img-fluid w-100 overflow-hidden radius-8" src="<?= base_url('assets/travgo/assets/images/home/slide-4.png'); ?>" alt="Sunset"></li>
      </ul>
    </div>

  </div>
  <!-- slider end -->

  <!-- service start -->
  <section class="service py-12">
    <!-- item 1 -->
    <a href="<?= base_url('/appuser/list?kat=1'); ?>">
      <figure class="item text-center">
        <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
          <img src="<?= base_url('assets/travgo/assets/images/home/event.png'); ?>" alt="airport" class="img-fluid backface-hidden" style="width: 30px;">
        </div>
        <figcaption>Event CVI</figcaption>
      </figure>
    </a>

    <!-- item 2 -->
    <a href="<?= base_url('/appuser/list?kat=4'); ?>">
      <figure class="item text-center">
        <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
          <img src="<?= base_url('assets/travgo/assets/images/home/merch.png'); ?>" alt="car" class="img-fluid backface-hidden" style="width: 30px;">
        </div>
        <figcaption>Merchandise</figcaption>
      </figure>
    </a>

    <!-- item 3 -->
    <a href="<?= base_url('/appuser/list?kat=2'); ?>">
      <figure class="item text-center">
        <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
          <img src="<?= base_url('assets/travgo/assets/images/home/camp.png'); ?>" alt="hotel" class="img-fluid backface-hidden" style="width: 30px;">
        </div>
        <figcaption>Campground</figcaption>
      </figure>
    </a>

    <!-- item 4 -->
    <!-- <a href="service-location.html">
      <figure class="item text-center">
        <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
          <img src="<?= base_url('assets/travgo/assets/images/home/villa.png'); ?>" alt="hotel" class="img-fluid backface-hidden" style="width: 30px;">
        </div>
        <figcaption>Membership</figcaption>
      </figure>
    </a> -->
  </section>
  <!-- service end -->

  <!-- visited start -->
  <section class="visited py-12">
    <!-- title -->
    <div class="title d-flex align-items-center justify-content-between">
      <h2 class="shrink-0">Event</h2>
      <div class="custom-pagination visited-pagination"></div>
    </div>

    <div class="swiper visited-swiper">
      <div class="swiper-wrapper">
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
          <!-- item-1 -->
          <div class="swiper-slide place-card">
            <a href="<?php echo site_url('appuser/lihat_event/' . $row->id_wisata); ?>">
              <div class="image position-relative">
                <img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="desert" class="img-fluid w-100 overflow-hidden radius-8">

              </div>
              <div class="content">
                <h4 class="limit-2-lines">
                  <?= $row->nama_wisata; ?>
                </h4>
                <p class="d-flex align-items-center gap-04 location">
                  <img src="<?= base_url('assets/travgo/assets/svg/map-marker.svg'); ?>" alt="icon">
                  <?= mb_strimwidth($row->lokasi_wisata, 0, 20, "..."); ?>
                </p>
                <p class="d-flex align-items-center gap-04 location">
                </p>
                <p class="d-flex align-items-center gap-04 location">
                  <img style="width: 16px;" src="<?= base_url('assets/travgo/assets/svg/calendar.svg'); ?>" alt="icon">
                  <?= date('d M ', strtotime($row->tgl_event_mulai)); ?> - <?= date('d M Y', strtotime($row->tgl_event_selesai)); ?>
                </p>
                <div class="price d-flex align-items-center justify-content-between">
                  <h3>
                    <?php if (!empty($tarifwisata)) {
                      echo number_to_currency($tarifwisata, 'IDR', 'id_ID', 0);
                    } ?>
                  </h3>
                </div>
              </div>
            </a>
          </div>
        <?php } ?>
      </div>
    </div>
  </section>
  <!-- visited end -->

  <?php $count = 0;  ?>

  <!-- Merchandise START -->
  <section class="all-place py-12">
    <!-- title -->
    <div class="title d-flex align-items-center justify-content-between">
      <h2 class="shrink-0">Merchandise Event</h2>
      <a href="<?= base_url('/appuser/list?kat=4'); ?>" class="shrink-0 d-inline-block">Lihat Semua</a>
    </div>

    <div class="grid">
      <?php
      // Tambahkan counter
      foreach ($dt_souvenir as $row) {
        if ($count >= 4) { // Jika sudah 4 item, break
          break;
        }

        if ($row->aktif == 1) {
          $wisataaktif = 'Buka';
        } else {
          $wisataaktif = 'Tutup';
        }

        $id_wisata = $row->id_wisata;

        $dt_tarif = $model_app->getTarifwisataStart($id_wisata);
        if (!empty($dt_tarif)) {
          foreach ($dt_tarif as $trf) {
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
        <!-- item -->
        <div class="place-card">
          <a href="<?php echo site_url('appuser/lihat_merchandise/' . $row->id_wisata); ?>">
            <div class="image position-relative">
              <img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="desert" class="img-fluid w-100 overflow-hidden radius-8">
            </div>
            <div class="content">
              <h4 class="limit-2-lines">
                <?= $row->nama_wisata; ?>
              </h4>

              <div class="price d-flex align-items-center justify-content-between">
                <h3><?= $tarifwisata; ?></h3>
              </div>
            </div>
          </a>
        </div>
      <?php
        $count++; // Counter bertambah setelah item ditampilkan
      }
      ?>
    </div>
  </section>

  <!-- Merchandise end -->

  <!-- Campground start -->
  <section class="budget pt-12">
    <!-- title -->
    <div class="title d-flex align-items-center justify-content-between">
      <h2 class="shrink-0">Campground</h2>
      <a href="<?= base_url('/appuser/list?kat=2'); ?>" class="shrink-0 d-inline-block">Lihat Semua</a>
    </div>

    <ul>
      <?php foreach ($dt_homestay as $row) {
        if ($row->aktif == 1) {
          $wisataaktif = 'Buka';
        } else {
          $wisataaktif = 'Tutup';
        }
        if ($count >= 5) { // Jika sudah 5 item, break
          break;
        }
        $id_homestay = $row->id_wisata;
        $idx_wisata['id_wisata'] = $row->id_wisata;

        $dt_tarif = $model_app->getTarifwisataStart($id_homestay);
        foreach ($dt_tarif as $trf) {
          $tarifhomestay = $trf->nominal_tarif;
        }
      ?>
        <!-- item 1 -->
        <li>
          <a href="<?php echo site_url('appuser/lihat_campground/' . $row->id_wisata); ?>" class="d-flex align-items-center gap-12">
            <div class="image shrink-0 overflow-hidden radius-8">
              <img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="Place" class="img-fluid w-100 h-100 object-fit-cover">
            </div>

            <div class="content shrink-0 d-flex align-items-center gap-12 justify-content-between flex-grow">
              <div>
                <h4><?= mb_strimwidth($row->nama_wisata, 0, 30, '...'); ?></h4>
                <p class="d-flex align-items-center gap-8 location ms-0">
                  <img src="<?= base_url('assets/travgo/assets/svg/map-marker.svg'); ?>" alt="icon" loading="lazy">
                  <?= mb_strimwidth($row->lokasi_wisata, 0, 20, "..."); ?>
                </p>
                <p class="d-flex align-items-center gap-8 location mt-1" style="margin-left: 3px;">
                  <?php
                  $dt_fasilitas = $model_app->getFasilitasWisata($row->id_wisata);
                  if (!empty($dt_fasilitas)) {
                    foreach ($dt_fasilitas as $key => $fs) {
                      if ($key == 5) {
                        break;
                      } ?>
                      <i class="<?= $fs->icon; ?> me-1" style="color: gray;"></i>
                  <?php }
                  } ?>
                </p>
                <div class="price custom d-flex align-items-center justify-content-between">
                  <h5><?= mb_strimwidth('Rp. ' . number_format($tarifhomestay, 0, ',', '.')  . '/ orang', 0, 20, "..."); ?></h5>
                </div>
              </div>
            </div>
          </a>
        </li>
      <?php } ?>
    </ul>
  </section>
  <!-- budget end -->

</main>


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