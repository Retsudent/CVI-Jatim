<main>
  <!-- onboarding start -->
  <section class="onboarding">
    <div class="swiper onboarding-swiper">
      <div class="swiper-wrapper">
        <!-- item-1 -->
        <div class="swiper-slide">
          <div class="image position-relative">
            <img src="<?php echo base_url('assets/splash/images/onboarding/slide-1.png'); ?>" alt="Slide" class="w-100 h-100 object-fit-cover">
          </div>
          <div class="content text-center">
            <h2>Selamat datang!</h2>
            <p>Desa Wisata Kare di Kabupaten madiun menawarkan banyak destinasi wisata untuk healing bersama keluarga.
            </p>
          </div>
        </div>

        <!-- item-2 -->
        <div class="swiper-slide">
          <div class="image position-relative">
            <img src="<?php echo base_url('assets/splash/images/onboarding/slide-2.png'); ?>" alt="Slide" class="w-100 h-100 object-fit-cover">
          </div>
          <div class="content text-center">
            <h2>Rencanakan liburanmu</h2>
            <p>Dengan adanya “Nama Aplikasi”, kamu bisa membuat liburanmu lebih Aman, Nyaman, dan Menyenangkan.
            </p>
          </div>
        </div>

        <!-- item-3 -->
        <div class="swiper-slide">
          <div class="image position-relative">
            <img src="<?php echo base_url('assets/splash/images/onboarding/slide-3.png'); ?>" alt="Slide" class="w-100 h-100 object-fit-cover">
          </div>
          <div class="content text-center">
            <h2>Pesan tiket Online!</h2>
            <p>Kamu bisa memesan tiket objek wisata secara online, dan bisa kamu akses kapanpun dan dimanapun.
            </p>
          </div>
        </div>

        <!-- item-4 -->
        <div class="swiper-slide">
          <div class="image position-relative">
            <img src="<?php echo base_url('assets/splash/images/onboarding/welcome.png'); ?>" alt="Slide" class="w-100 h-100 object-fit-cover">
          </div>
          <div class="content text-center">
            <h2>Wisata Lebih Menarik</h2>
            <p>Curi Start Untuk Rencanakan Liburanmu, Booking Tiket Sekarang Lebih Hemat! </p>
            <a href="<?php echo site_url('authapp/login'); ?>" class="btn-primary btn-get-started">Masuk Sekarang</a>
            <h6>Belum punya akun? <a href="<?php echo site_url('authapp/register'); ?>"> Daftar, yuk!</a></h6>
          </div>
        </div>
      </div>

    </div>

    <div class="slider-footer">
      <div class="row align-items-center">
        <div class="col-6">
          <button type="button" class="skip-btn">
            <img src="<?php echo base_url('assets/splash/svg/arrow-circle.svg'); ?>" alt="Arrow">
            Skip
          </button>
        </div>
        <div class="col-6">
          <div class="custom-pagination swiper-pagination"></div>
        </div>
      </div>
    </div>
  </section>
  <!-- onboarding end -->
</main>