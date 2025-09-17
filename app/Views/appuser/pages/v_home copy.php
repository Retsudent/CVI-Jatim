<main class="home">
  <!-- menu, side-menu start -->
  <section class="wrapper dz-mode">
    <!-- menu -->
    <div class="menu">
      <button class="toggle-btn">
        <img src="<?= base_url('assets/travgo/assets/svg/menu/burger-white.svg'); ?>" alt="" class="icon">
      </button>
      <div class="btn-grp d-flex align-items-center gap-16">
        <label for="mode-change" class="mode-change d-flex align-items-center justify-content-center">
          <input type="checkbox" id="mode-change">
          <img src="<?= base_url('assets/travgo/assets/svg/menu/sun-white.svg'); ?>" alt="icon" class="sun">
          <img src="<?= base_url('assets/travgo/assets/svg/menu/moon-white.svg'); ?>" alt="icon" class="moon">
        </label>
        <a href="./profile/user-profile.html">
          <img src="<?= base_url('assets/travgo/assets/svg/menu/profile-white.svg'); ?>" alt="icon">
        </a>
      </div>
    </div>
    <div class="m-menu__overlay"></div>
    <!-- main menu -->
    <div class="m-menu">
      <div class="m-menu__header">
        <button class="m-menu__close">
          <img src="<?= base_url('assets/travgo/assets/svg/menu/close-white.svg'); ?>" alt="icon">
        </button>
        <div class="menu-user">
          <img src="<?= base_url('assets/travgo/assets/images/profile/avatar.png'); ?>" alt="avatar">
          <div>
            <a href="#!">angela mayer</a>
            <h3>
              Verified user · Membership
            </h3>
          </div>
        </div>
      </div>
      <ul>
        <li>
          <h2 class="menu-title">menu</h2>
        </li>

        <li>
          <a href="home.html">
            <div class="d-flex align-items-center gap-16">
              <span class="icon">
                <img src="<?= base_url('assets/travgo/assets/svg/menu/pie-white.svg'); ?>" alt="">
              </span>
              overview
            </div>
            <img src="<?= base_url('assets/travgo/assets/svg/menu/chevron-right-black.svg'); ?>" alt="">
          </a>
        </li>
        <li>
          <a href="<?= base_url('assets/travgo/page.html'); ?>">
            <div class="d-flex align-items-center gap-16">
              <span class="icon">
                <img src="<?= base_url('assets/travgo/assets/svg/menu/page-white.svg'); ?>" alt="">
              </span>
              pages
            </div>
            <img src="<?= base_url('assets/travgo/assets/svg/menu/chevron-right-black.svg'); ?>" alt="">
          </a>
        </li>
        <li>
          <h2 class="menu-title">others</h2>
        </li>

        <li>
          <label class="a-label__chevron" for="item-4">
            <span class="d-flex align-items-center gap-16">
              <span class="icon">
                <img src="<?= base_url('assets/travgo/assets/svg/menu/grid-white.svg'); ?>" alt="">
              </span>
              components
            </span>
            <img src="<?= base_url('assets/travgo/assets/svg/menu/chevron-right-black.svg'); ?>" alt="">
          </label>
          <input type="checkbox" id="item-4" name="item-4" class="m-menu__checkbox">
          <div class="m-menu">
            <div class="m-menu__header">
              <label class="m-menu__toggle" for="item-4">
                <img src="<?= base_url('assets/travgo/assets/svg/menu/back-white.svg'); ?>" alt="">
              </label>
              <span class="m-menu__header-title">components</span>
            </div>
            <ul>
              <li>
                <a href="<?= base_url('assets/travgo/components/splash-screen.html'); ?>">
                  <div class="d-flex align-items-center gap-16">
                    <span class="icon">
                      <img src="<?= base_url('assets/travgo/assets/svg/menu/box-white.svg'); ?>" alt="icon">
                    </span>
                    splash screen
                  </div>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <li>
          <label class="a-label__chevron" for="item-5">
            <span class="d-flex align-items-center gap-16">
              <span class="icon">
                <img src="<?= base_url('assets/travgo/assets/svg/menu/gear-white.svg'); ?>" alt="">
              </span>
              settings
            </span>
            <img src="<?= base_url('assets/travgo/assets/svg/menu/chevron-right-black.svg'); ?>" alt="">
          </label>
          <input type="checkbox" id="item-5" name="item-5" class="m-menu__checkbox">
          <div class="m-menu">
            <div class="m-menu__header">
              <label class="m-menu__toggle" for="item-5">
                <img src="<?= base_url('assets/travgo/assets/svg/menu/back-white.svg'); ?>" alt="">
              </label>
              <span class="m-menu__header-title">settings</span>
            </div>
            <ul>
              <li>
                <a href="./profile/user-address.html">
                  <div class="d-flex align-items-center gap-16">
                    <span class="icon">
                      <img src="<?= base_url('assets/travgo/assets/svg/menu/box-white.svg'); ?>" alt="icon">
                    </span>
                    My Address
                  </div>
                </a>
              </li>
              <li>
                <a href="./profile/user-payment.html">
                  <div class="d-flex align-items-center gap-16">
                    <span class="icon">
                      <img src="<?= base_url('assets/travgo/assets/svg/menu/box-white.svg'); ?>" alt="icon">
                    </span>
                    Payment Method
                  </div>
                </a>
              </li>
              <li>
                <a href="./profile/change-password.html">
                  <div class="d-flex align-items-center gap-16">
                    <span class="icon">
                      <img src="<?= base_url('assets/travgo/assets/svg/menu/box-white.svg'); ?>" alt="icon">
                    </span>
                    Change Password
                  </div>
                </a>
              </li>
              <li>
                <a href="./profile/forgot-password.html">
                  <div class="d-flex align-items-center gap-16">
                    <span class="icon">
                      <img src="<?= base_url('assets/travgo/assets/svg/menu/box-white.svg'); ?>" alt="icon">
                    </span>
                    Forgot Password
                  </div>
                </a>
              </li>
              <li>
                <a href="./profile/security.html">
                  <div class="d-flex align-items-center gap-16">
                    <span class="icon">
                      <img src="<?= base_url('assets/travgo/assets/svg/menu/box-white.svg'); ?>" alt="icon">
                    </span>
                    Security
                  </div>
                </a>
              </li>
              <li>
                <a href="./profile/user-language.html">
                  <div class="d-flex align-items-center gap-16">
                    <span class="icon">
                      <img src="<?= base_url('assets/travgo/assets/svg/menu/box-white.svg'); ?>" alt="icon">
                    </span>
                    Language
                  </div>
                </a>
              </li>
              <li>
                <a href="./profile/notifications.html">
                  <div class="d-flex align-items-center gap-16">
                    <span class="icon">
                      <img src="<?= base_url('assets/travgo/assets/svg/menu/box-white.svg'); ?>" alt="icon">
                    </span>
                    Notifications
                  </div>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <li class="dz-switch">
          <div class="a-label__chevron">
            <div class="d-flex align-items-center gap-16">
              <span class="icon">
                <img src="<?= base_url('assets/travgo/assets/svg/menu/moon-white.svg'); ?>" alt="">
              </span>
              switch to dark mode
            </div>
            <label class="toggle-switch" for="enableMode">
              <input type="checkbox" id="enableMode" class="mode-switch">
              <span class="slider"></span>
            </label>
          </div>
        </li>
      </ul>
    </div>
    <!-- end main menu -->
  </section>
  <!-- menu, side-menu end -->

  <!-- slider start -->
  <div class="splide" id="real-image-slider">
    <div class="splide__track">
      <ul class="splide__list">
        <li class="splide__slide"><img class="img-fluid w-100 overflow-hidden radius-8" src="https://images.unsplash.com/photo-1605460375648-278bcbd579a6?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxNjA3fDB8MHxzZWFyY2h8Mnx8YmVhY2h8ZW58MHx8MHx8&ixlib=rb-4.0.3&q=80&w=800" alt="Beach"></li>
        <li class="splide__slide"><img class="img-fluid w-100 overflow-hidden radius-8" src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxNjA3fDB8MHxzZWFyY2h8Mnx8bW91bnRhaW58ZW58MHx8MHx8&ixlib=rb-4.0.3&q=80&w=800" alt="Mountain"></li>
        <li class="splide__slide"><img class="img-fluid w-100 overflow-hidden radius-8" src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxNjA3fDB8MHxzZWFyY2h8M3x8c2VhfGVufDB8fDB8fA%3D%3D&ixlib=rb-4.0.3&q=80&w=800" alt="Sea"></li>
        <li class="splide__slide"><img class="img-fluid w-100 overflow-hidden radius-8" src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxNjA3fDB8MHxzZWFyY2h8Mnx8c3VuJTIwc2V0fGVufDB8fDB8fA%3D%3D&ixlib=rb-4.0.3&q=80&w=800" alt="Sunset"></li>
      </ul>
    </div>

  </div>
  <!-- slider end -->

  <!-- service start -->
  <section class="service py-12">
    <!-- item 1 -->
    <a href="service-location.html">
      <figure class="item text-center">
        <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
          <img src="<?= base_url('assets/travgo/assets/images/home/airport.png'); ?>" alt="airport" class="img-fluid backface-hidden">
        </div>
        <figcaption>EventCVI</figcaption>
      </figure>
    </a>

    <!-- item 2 -->
    <a href="service-location.html">
      <figure class="item text-center">
        <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
          <img src="<?= base_url('assets/travgo/assets/images/home/car-rental.png'); ?>" alt="car" class="img-fluid backface-hidden">
        </div>
        <figcaption>Merchandise</figcaption>
      </figure>
    </a>

    <!-- item 3 -->
    <a href="service-location.html">
      <figure class="item text-center">
        <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
          <img src="<?= base_url('assets/travgo/assets/images/home/hotel.png'); ?>" alt="hotel" class="img-fluid backface-hidden">
        </div>
        <figcaption>Campground</figcaption>
      </figure>
    </a>

    <!-- item 4 -->
    <a href="service-location.html">
      <figure class="item text-center">
        <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
          <img src="<?= base_url('assets/travgo/assets/images/home/villa.png'); ?>" alt="hotel" class="img-fluid backface-hidden">
        </div>
        <figcaption>Membership</figcaption>
      </figure>
    </a>
  </section>
  <!-- service end -->

  <!-- visited start -->
  <section class="visited py-12">
    <!-- title -->
    <div class="title d-flex align-items-center justify-content-between">
      <h2 class="shrink-0">Event CVI</h2>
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
            <a href="<?php echo site_url('appuser/lihat/' . $row->id_wisata); ?>">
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
                  <img style="width: 16px;" src="<?= base_url('assets/travgo/assets/svg/calendar.svg'); ?>" alt="icon">
                  Polynesia, French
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



  <!-- Merchandise START -->
  <section class="all-place py-12">
    <!-- title -->
    <div class="title d-flex align-items-center justify-content-between">
      <h2 class="shrink-0">Merchandise</h2>
      <a href="tour-guide.html" class="shrink-0 d-inline-block">Lihat Semua</a>
    </div>

    <div class="grid">
      <?php
      $count = 0; // Tambahkan counter
      foreach ($dt_homestay as $row) {
        if ($count >= 4) { // Jika sudah 4 item, break
          break;
        }

        if ($row->aktif == 1) {
          $wisataaktif = 'Buka';
        } else {
          $wisataaktif = 'Tutup';
        }

        $id_homestay = $row->id_wisata;
        $idx_wisata['id_wisata'] = $row->id_wisata;

        $dt_tarif = $model_app->getTarifwisataStart($id_homestay);
        foreach ($dt_tarif as $trf) {
          $tarifhomestay = $trf->nominal_tarif;
        }
      ?>
        <!-- item -->
        <div class="place-card">
          <a href="<?php echo site_url('appuser/lihat/' . $row->id_wisata); ?>">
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
              <div class="price d-flex align-items-center justify-content-between">
                <h3>$235</h3>
                <p class="d-flex align-items-center gap-04">
                  <img src="<?= base_url('assets/travgo/assets/svg/star-yellow.svg'); ?>" alt="icon">
                  4.4 <span>(32)</span>
                </p>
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
      <a href="hotels.html" class="shrink-0 d-inline-block">Lihat Semua</a>
    </div>

    <ul>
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
        <!-- item 1 -->
        <li>
          <a href="<?php echo site_url('appuser/lihat/' . $row->id_wisata); ?>" class="d-flex align-items-center gap-12">
            <div class="image shrink-0 overflow-hidden radius-8">
              <img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="Place" class="img-fluid w-100 h-100 object-fit-cover">
            </div>

            <div class="content shrink-0 d-flex align-items-center gap-12 justify-content-between flex-grow">
              <div>
                <h4><?= $row->nama_wisata; ?></h4>
                <p class="d-flex align-items-center gap-8 location">
                  <img src="<?= base_url('assets/travgo/assets/svg/map-marker.svg'); ?>" alt="icon">
                  <?= mb_strimwidth($row->lokasi_wisata, 0, 20, "..."); ?>
                </p>
              </div>
              <p class="price"><span>$20</span>/Person</p>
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