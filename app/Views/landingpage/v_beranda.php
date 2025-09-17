<?php

use App\Models\Model_app;

$this->model_app = new Model_app;
?>

<!--==============================
      Slider Area Start 
    ==============================-->
<section class="hero-layout1">
	<div>
		<div class="vs-carousel hero-slider2" data-slide-show="1" data-fade="true">
			<?php foreach ($dt_slider as $row) { ?>
				<div class="hero-slide hero-mask" data-bg-src="<?= base_url('home/banner/' . $row->filebanner); ?>">
					<div class="container">
						<div class="row align-items-center justify-content-between">
							<div class="col-lg-6">
								<div class="hero-content">
									<span class="hero-subtitle"><?= $row->title; ?></span>
									<h1 class="hero-title"><?= $row->subtitle; ?></h1>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="hero-form2" data-bg-src="<?php echo base_url('assets/landingpage/img/banner/map-bg.png') ?>">
									<div class="hero-bottom">
										<form class="hero-form">
											<div class="cate__box" data-bg-src="<?php echo base_url('assets/landingpage/img/shape/cate-bg.png') ?>">
												<div class="cate__list">
													<a class="cate-block" href="<?php echo base_url('home/tiketlist') ?>">
														<i class="cate-block__icon">
															<svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 576 512">
																<path d="M128 160h320v192H128V160zm400 96c0 26.5 21.5 48 48 48v96c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48v-96c26.5 0 48-21.5 48-48s-21.5-48-48-48v-96c0-26.5 21.5-48 48-48h480c26.5 0 48 21.5 48 48v96c-26.5 0-48 21.5-48 48zm-48-104c0-13.3-10.7-24-24-24H120c-13.3 0-24 10.7-24 24v208c0 13.3 10.7 24 24 24h336c13.3 0 24-10.7 24-24V152z" fill="currentColor" />
															</svg>
														</i>
														<span>Atraksi Wisata</span>
													</a>
													<a class="cate-block" href="<?php echo base_url('home/wisatalist') ?>">
														<i class="cate-block__icon">
															<svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 576 512">
																<path d="M288 0c-69.6 0-126 56.4-126 126 0 56.3 82.4 158.8 113.9 196 6.4 7.5 17.8 7.5 24.2 0C331.7 284.8 414 182.3 414 126 414 56.4 357.6 0 288 0zm0 168c-23.2 0-42-18.8-42-42s18.8-42 42-42 42 18.8 42 42-18.8 42-42 42zM20.1 216A32 32 0 0 0 0 245.7v250.3c0 11.3 11.4 19.1 21.9 14.9L160 448V214.9c-8.8-16-16.1-31.5-21.3-46.4L20.1 216zM288 359.7c-14.1 0-27.4-6.2-36.5-17-19.7-23.2-40.6-49.6-59.5-76.7v182l192 64V266c-18.9 27.1-39.8 53.5-59.5 76.7-9.1 10.8-22.4 17-36.5 17zm266.1-198.5L416 224v288l139.9-56A32 32 0 0 0 576 426.3V176c0-11.3-11.4-19.1-21.9-14.9z" fill="currentColor" />
															</svg>
														</i>
														<span>Paket Wisata</span>
													</a>
													<a class="cate-block" href="<?php echo base_url('home/homestaylist') ?>">
														<i class="cate-block__icon">
															<svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 576 512">
																<path d="M560 64c8.8 0 16-7.2 16-16V16c0-8.8-7.2-16-16-16H16C7.2 0 0 7.2 0 16v32c0 8.8 7.2 16 16 16h16v384H16c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h240v-80c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v80h240c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16h-16V64h16zm-304 44.8c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4zm0 96c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4zm-128-96c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4zM179.2 256h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8zM192 384c0-53 43-96 96-96s96 43 96 96H192zm256-140.8c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4zm0-96c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4z" fill="currentColor" />
															</svg>
														</i>
														<span>Homestay</span>
													</a>
													<a class="cate-block" href="<?php echo base_url('home/souvenirlist') ?>">
														<i class="cate-block__icon">
															<svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 576 512">
																<path d="M352 160v-32C352 57.4 294.6 0 224 0 153.4 0 96 57.4 96 128v32H0v272c0 44.2 35.8 80 80 80h288c44.2 0 80-35.8 80-80V160h-96zm-192-32c0-35.3 28.7-64 64-64s64 28.7 64 64v32H160v-32zm160 120c-13.3 0-24-10.7-24-24s10.7-24 24-24 24 10.7 24 24-10.7 24-24 24zm-192 0c-13.3 0-24-10.7-24-24s10.7-24 24-24 24 10.7 24 24-10.7 24-24 24z" fill="currentColor" />
															</svg>
														</i>
														<span>Souvenir</span>
													</a>
												</div>
											</div>
										</form>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			<?php } ?>
		</div>
		<div>
			<button class="icon-btn prev-btn" data-slick-prev=".hero-slider2"><i class="fas fa-chevron-left"></i></button>
			<button class="icon-btn next-btn" data-slick-next=".hero-slider2"><i class="fas fa-chevron-right"></i></button>
		</div>
	</div>
</section>
<!--==============================
    Slider Area End 
  ==============================-->

<!--==============================
      Atraksi Wisata Start 
  ==============================-->
<section class="space space-extra-bottom bg-light shape-mockup-wrap" data-bg-src="<?php echo base_url('assets/landingpage/img/shape/Bg.png') ?>">
	<div class="shape-mockup d-none d-xl-block  z-index-negative" data-bottom="13%" data-left="0%">
		<img src="<?php echo base_url('assets/landingpage/img/shape/Ilustrasi_Wisata_1.png') ?>" alt="circle" loading="lazy">
	</div>
	<div class="container">
		<div class="row justify-content-between align-items-center">
			<div class="col-lg-5 col-md-12">
				<div class="title-area">
					<span class="sec-subtitle">Pilihan Terbaik</span>
					<h2 class="sec-title h1">Atraksi Wisata</h2>
					<p class="sec-text">Jelajahi beragam destinasi wisata populer dengan Atraksi Wisata pilihan ini.</p>
				</div>
			</div>
		</div>
		<div class="row vs-carousel" data-slide-show="3" data-arrows="false" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1" adaptiveHeight="true">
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
				$dt_tarif = $this->model_app->getTarifwisataStart($id_wisata);
				foreach ($dt_tarif as $trf) {
					$tarifwisata = $trf->nominal_tarif;
					$namatarifwisata = $trf->nama_tarif;
				}
			?>

				<div class="col-xl-4">
					<div class="vs-blog blog-style3">
						<div class="blog-img destination-style1">
							<a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>">
								<img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="<?= $row->nama_wisata; ?>" loading="lazy">
							</a>
							<span class="destination-price"><?= $wisataaktif; ?></span>
						</div>
						<div class="blog-content">
							<h2 class="blog-title" style="text-overflow: ellipsis; width: 320px; white-space: nowrap; overflow:hidden;"><a href="<?php echo site_url('home/wisata/' . $row->id_wisata); ?>"><?= $row->nama_wisata; ?></a></h2>
							<p class="package-text" style="text-overflow: ellipsis; width: 320px; white-space: nowrap; overflow:hidden;"><?= $row->lokasi_wisata; ?></p>
							<div class="blog-bottom">
								<span class="package-price"><?php if (!empty($tarifwisata)) {
																echo number_to_currency($tarifwisata, 'IDR', 'id_ID', 0);
															} ?></span>
								<a class="vs-btn style4" href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>">Lihat</a>
							</div>
						</div>
					</div>
				</div>

			<?php } ?>
		</div>
		<div class="text-center mb-30 wow fadeInUp pt-lg-2" data-wow-delay="0.7s">
			<a href="<?php echo site_url('home/tiketlist') ?>" class="vs-btn">Lihat Lainnya</a>
		</div>
	</div>
</section>
<!--==============================
      Atraksi Wisata Area End 
  ==============================-->

<!--==============================
Diskon Area Start 
==============================-->

<div class="offer--layout">
	<div class="container">
		<div class="row vs-carousel offer-block style2" data-slide-show="1" data-arrows="false" data-lg-slide-show="1" data-md-slide-show="1" data-sm-slide-show="1" adaptiveHeight="true">
			<?php foreach ($dt_headerpromo as $row) { ?>
				<img src="<?= base_url('home/banner/' . $row->filebanner); ?>" alt="" class="offer-content-custom" loading="lazy">
			<?php } ?>
		</div>
	</div>
</div>

<!--==============================
	Diskon Area End 
==============================-->

<!--==============================
    Homestay Area Start 
  ==============================-->
<section class="space-top space-extra-bottom blog-wrapper1 shape-mockup-wrap">
	<div class="shape-mockup d-none d-xl-block jump z-index-negative" data-bottom="20%" data-left="5%">
		<img src="<?php echo base_url('assets/landingpage/img/shape/Dot.png') ?>" alt="Dots" loading="lazy">
	</div>
	<div class="shape-mockup d-none d-xl-block spin z-index-negative" data-bottom="-5%" data-right="-5%">
		<img src="<?php echo base_url('assets/landingpage/img/shape/circle1.png') ?>" alt="Circle" loading="lazy">
	</div>
	<div class="shape-mockup d-none d-xl-block ripple-animation z-index-negative" data-top="10%" data-left="10%">
		<img src="<?php echo base_url('assets/landingpage/img/shape/Ilustrasi_Homestay_1.png') ?>" alt="plane" loading="lazy">
	</div>
	<div class="container ">
		<div class="row justify-content-center text-center">
			<div class="col-xl-6 col-lg-8 wow fadeInUp" data-wow-delay="0.3s">
				<div class="title-area">
					<span class="sec-subtitle">Pilihan Terbaik</span>
					<h2 class="sec-title h1">Homestay</h2>
					<p class="sec-text">Sambut liburan dengan keliling wilayah Desa Wisata Kare Kabupaten Madiun. <br>Ada hal menarik yang akan kamu temukan disini.</p>
				</div>
			</div>
		</div>
		<div class="row vs-carousel" data-slide-show="3" data-arrows="false" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="1">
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

				$dt_tarif = $this->model_app->getTarifwisataStart($id_homestay);
				foreach ($dt_tarif as $trf) {
					$tarifhomestay = $trf->nominal_tarif;
				}
			?>
				<div class="col-xl-3 col-lg-6 col-sm-6">
					<div class="package-style1">
						<div class="package-img destination-style1">
							<a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>">
								<img class="w-100" src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="<?= $row->nama_wisata; ?>" loading="lazy">
							</a>
							<span class="destination-price"><?= $wisataaktif; ?></span>
						</div>
						<div class="package-content">
							<h3 class="package-title" style="text-overflow: ellipsis; width: 230px; white-space: nowrap; overflow:hidden;"><a href="<?php echo site_url('home/lihat/' . $row->id_wisata) ?>"><?= $row->nama_wisata; ?></a></h3>
							<p class="package-text" style="text-overflow: ellipsis; width: 230px; white-space: nowrap; overflow:hidden;"><?= $row->lokasi_wisata; ?></p>
							<div class="package-meta">
								<?php
								$dt_fasilitas = $this->model_app->getFasilitasWisata($id_homestay);
								foreach ($dt_fasilitas as $fs) {
									echo '<a href="#"><i class="' . $fs->icon . '"></i></a>';
								}
								?>
							</div>
							<div class="package-footer">
								<span class="package-price"><?= number_to_currency($tarifhomestay, 'IDR', 'id_ID', 0); ?></span>
								<a class="tab-text">/Malam/Kamar</a>
								<a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>" class="vs-btn style4">Lihat</a>
							</div>
						</div>
					</div>
				</div>
			<?php } ?>
		</div>
		<div class="text-center pt-lg-2">
			<a href="<?php echo site_url('home/homestaylist'); ?>" class="vs-btn">Lihat Lainnya</a>
		</div>
	</div>
</section>
<!--==============================
    Homestay Area End 
  ==============================-->


<!--==============================
    paket Wisata Area Start 
  ==============================-->
<section class="space space-extra-bottom bg-light shape-mockup-wrap" data-bg-src="<?php echo base_url('assets/landingpage/img/shape/Bg.png') ?>">
	<div class="shape-mockup d-none d-xl-block  z-index-negative" data-bottom="13%" data-left="0%">
		<img src="<?php echo base_url('assets/landingpage/img/shape/Ilustrasi_Wisata_1.png') ?>" alt="circle" loading="lazy">
	</div>
	<div class="container" style="margin-bottom: 200px;">
		<div class="row justify-content-between align-items-center">
			<div class="col-lg-5 col-md-12">
				<div class="title-area">
					<span class="sec-subtitle">Pilihan Terbaik</span>
					<h2 class="sec-title h1">Paket Wisata</h2>
					<p class="sec-text">Pengalaman bertualang terbaik menantimu! paket wisata dengan suguhan alam dan keramahan masyarakat ada di sini.</p>
				</div>
			</div>
		</div>
		<div class="row destinationSlide vs-carousel" data-slide-show="3" data-arrows="false" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1">
			<?php foreach ($dt_paket as $row) {
				if ($row->aktif == 1) {
					$wisataaktif = 'Buka';
				} else {
					$wisataaktif = 'Tutup';
				}
				if ($dt_wisata == 5) {
					break;
				}
				$id_wisata = $row->id_wisata;
				$dt_tarif = $this->model_app->getTarifwisataStart($id_wisata);
				foreach ($dt_tarif as $trf) {
					$tarifwisata = $trf->nominal_tarif;
					$namatarifwisata = $trf->nama_tarif;
				}

			?>
				<div class="col-xl-4">
					<div class="destination-style1">
						<a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>">
							<img src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="<?= $row->nama_wisata; ?>" loading="lazy">
						</a>
						<span class="destination-price"><?= $wisataaktif; ?></span>
						<div class="destination-info">
							<h4 class="destination-name" style="text-overflow: ellipsis; width: 310px; white-space: nowrap; overflow:hidden; color: var(--white-color);"><a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>"><?= $row->nama_wisata; ?></a></h4>
							<!--
						<a class="tab-text" style="color: var(--white-color);"><?= $namatarifwisata; ?></a>
						-->
							<span class="package-price" style="color: var(--white-color);"><?= number_to_currency($tarifwisata, 'IDR', 'id_ID', 0); ?></span>
						</div>
					</div>
				</div>
			<?php } ?>
		</div>
		<div class="text-center pt-lg-2">
			<a href="<?php echo site_url('home/wisatalist'); ?>" class="vs-btn mb-4">Lihat Lainnya</a>
		</div>
	</div>
</section>
<!--==============================
    Paket Wisata Area End 
==============================-->

<!--==============================
Youtube Area Start 
==============================-->

<div class="offer--layout">
	<div class="container">
		<div class="row vs-carousel yt-block style2" data-slide-show="1" data-arrows="false" data-lg-slide-show="1" data-md-slide-show="1" data-sm-slide-show="1" adaptiveHeight="true">
			<?php foreach ($dt_video as $row) { ?>
				<div class="yt-gallery">
					<img src="<?= base_url('home/banner/' . $row->filebanner); ?>" alt="" class="yt-content-custom" loading="lazy">
					<div class="gallery-content">
						<a href="<?= base64_decode($row->link); ?>" class="play-btn style2 popup-video"><i class="fas fa-play"></i></a>
					</div>
				</div>
			<?php } ?>
		</div>
	</div>
</div>

<!--==============================
	Youtube Area End 
==============================-->


<!--==============================
    Souvenir Area Start 
  ==============================-->

<section class="space-top space-extra-bottom blog-wrapper1 shape-mockup-wrap">
	<div class="shape-mockup d-none d-xl-block jump z-index-negative" data-bottom="20%" data-left="5%">
		<img src="<?php echo base_url('assets/landingpage/img/shape/Dot.png') ?>" alt="Dots" loading="lazy">
	</div>
	<div class="shape-mockup d-none d-xl-block spin z-index-negative" data-bottom="-5%" data-right="-5%">
		<img src="<?php echo base_url('assets/landingpage/img/shape/circle1.png') ?>" alt="Circle" loading="lazy">
	</div>
	<div class="shape-mockup d-none d-xl-block ripple-animation z-index-negative" data-top="10%" data-left="10%">
		<img src="<?php echo base_url('assets/landingpage/img/shape/Ilustrasi_Suvenir_1.png') ?>" alt="plane" loading="lazy">
	</div>
	<div class="container ">
		<div class="row justify-content-center text-center">
			<div class="col-xl-6 col-lg-8 wow fadeInUp" data-wow-delay="0.3s">
				<div class="title-area">
					<span class="sec-subtitle">Pilihan Terbaik</span>
					<h2 class="sec-title h1">Souvenir</h2>
					<p class="sec-text">Dapatkan Souvenir sebagai oleh oleh khas wilayah Desa Wisata. <br>Souvenir merupakan original produk masyarakat Desa Kare.</p>
				</div>
			</div>
		</div>
		<div class="row vs-carousel" data-slide-show="4" data-arrows="false" data-lg-slide-show="3" data-md-slide-show="2" data-sm-slide-show="1">
			<?php foreach ($dt_souvenir as $row) {
				if ($row->aktif == 1) {
					$wisataaktif = 'Buka';
				} else {
					$wisataaktif = 'Tutup';
				}
				if ($dt_wisata == 5) {
					break;
				}
				$id_souvenir = $row->id_wisata;
				$dt_tarif = $this->model_app->getTarifwisataStart($id_souvenir);
				foreach ($dt_tarif as $trf) {
					$tarifsourvenir = $trf->nominal_tarif;
					$namatarifsouvenir = $trf->nama_tarif;
				}
			?>
				<div class="col-xl-3 col-lg-6 col-sm-6">
					<div class="package-style1">
						<div class="package-img destination-style1">
							<a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>"><img class="w-100" src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="<?= $row->nama_wisata; ?>"></a>
							<span class="destination-price"><?= $wisataaktif; ?></span>
						</div>
						<div class="package-content">
							<h3 class="package-title" style="text-overflow: ellipsis; width: 240px; white-space: nowrap; overflow:hidden;"><a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>"><?= $row->nama_wisata; ?></a></h3>
							<p class="package-text" style="text-overflow: ellipsis; width: 250px; white-space: nowrap; overflow:hidden;"><?= $row->lokasi_wisata; ?></p>
							<!--
						<div class="package-meta">
							<a href="#"><i class="fas fa-calendar-alt"></i> Days: 4</a>
							<a href="#"><i class="fas fa-user"></i> People: 3</a>
						</div>
						-->
							<div class="package-footer">
								<span class="package-price"><?php if (!empty($tarifsourvenir)) {
																echo number_to_currency($tarifsourvenir, 'IDR', 'id_ID', 0);
															} ?></span>
								<a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>" class="vs-btn style4">Lihat</a>
							</div>
						</div>
					</div>
				</div>
			<?php } ?>
		</div>
	</div>
	<div class="text-center pt-lg-2">
		<a href="<?php echo site_url('home/souvenirlist') ?>" class="vs-btn">Lihat Lainnya</a>
	</div>
</section>
<!--==============================
    Souvenir Area End 
  ==============================-->

<!--==============================
Foto Area Start 
==============================-->

<div class="offer--layout space space-extra-bottom">
	<div class="container">
		<div class="row vs-carousel offer-block style2" data-slide-show="1" data-arrows="false" data-lg-slide-show="1" data-md-slide-show="1" data-sm-slide-show="1" adaptiveHeight="true">
			<?php foreach ($dt_footerpromo as $row) { ?>
				<img src="<?= base_url('home/banner/' . $row->filebanner); ?>" alt="" class="offer-content-custom" loading="lazy">
			<?php } ?>
		</div>
	</div>
</div>

<!--==============================
	Foto Area End 
==============================-->