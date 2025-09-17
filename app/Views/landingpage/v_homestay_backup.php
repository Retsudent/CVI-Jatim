<?php foreach($dt_wisata as $row){ ?>
<section class="space-top space-extra-bottom">
	<div class="outer-wrap">
		<div class="filter-menu1 filter-menu-active wow fadeInUp wow-animated">
			<button class="tab-button active" data-filter=".tab-content1"><i class="fas fa-info-circle"></i>Informasi</button>
			<button class="tab-button" data-filter=".tab-content3"><i class="fas fa-map-marker-alt"></i>Lokasi</button>
			<button class="tab-button" data-filter=".tab-content4"><i class="fas fa-camera-retro"></i> Galeri</button>
		</div>
		<div class="container">
			<div class="shadow-content1">
				<div class="row">
					<div class="col-lg-12">
						<div class="filter-active tour-booking-active">
							<div class="filter-item tab-content1">
								<div class="row justify-content-between align-items-center">
									<div class="col-md-6">
										<h2 class="tab-title"><?= $row->nama_wisata;?></h2>
									</div>
									<div class="col-auto">
										<p class="tour-price"><strong style="color: var(--theme-color);">100.000</strong> / Kamar / Malam</p>
									</div>
								</div>
								<div class="info-image">
									<img src="<?= site_url('home/foto?id='.$row->id_wisata.'&foto='.$row->thumb_fotowisata);?>" alt="tours-img">
								</div>
								<p><?= $row->deskripsi_wisata;?></p>
                  <table class="infolist">
                    <tr>
                      <td class="info-heading">Prosedur Check-in</td>
                      <td class="info">13:00 WIB</td>
                    </tr>
                    <tr>
                      <td class="info-heading">Prosedur Check-out</td>
                      <td class="info">12:00 WIB</td>
                    </tr>
                    <tr>
                      <td class="info-heading">Sarapan</td>
                      <td class="info">Sarapan tersedia pukul 06:00 - 09:00 waktu lokal.</td>
                    </tr>
                    <tr>
                      <td class="info-heading">Kamar</td>
                      <td class="info">Tersedia 4 kamar tidur, 1 Kamar tidur 2 Tamu</td>
                    </tr>
                    <tr>
                      <td class="info-heading">Kebijakan Lainnya</td>
                      <td class="info">Tamu umur berapa pun bisa menginap di sini. Pastikan umur anak yang menginap sesuai dengan detail pemesanan.</td>
                    </tr>
                    <tr>
                      <td class="info-heading">Hewan peliharaan</td>
                      <td class="info">Tidak diperbolehkan membawa hewan peliharaan.</td>
                    </tr>
                    <tr>
                      <td class="info-heading">Dress Code</td>
                      <td class="info">Casual, light And comfortable</td>
                    </tr>
                    <tr>
                      <td class="info-heading">Fasilitas</td>
                      <td>
                        <table class="sub-infolist">
                          <tr>
                            <td class="info">Kamar Mandi Bersama</td>
                            <td class="info">Kipas Angin</td>
                            <td class="info">Musholla</td>
                            <td class="info">Sarapan Pagi</td>
                            <td class="info">Televisi</td>
                            <td class="info">Selfie Area</td>
                            <td class="info">Wifi Area</td>
                            <td class="info">Area Parkir</td>
                          </tr>
                        </table>
                      </td>
                    </tr>
                  </table>
                </div>
                
                <div class="filter-item tab-content3 col-12">
                  <h2 class="tab-title">Lokasi Homestay</h2>
                  <p class="tab-text">Jika kamu binung lokasi homestay, kamu bisa cek google maps berikut ya biar ngga tersesat.</p>
                  <div class="google-map">
                    <iframe
                      src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15814.350307910267!2d111.692003!3d-7.7273198!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e79b1cc36ef3f99%3A0x659f707e08823dfe!2sNirwana%20Wilis!5e0!3m2!1sid!2sid!4v1719676820315!5m2!1sid!2sid"
                      loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                  </div>
                </div>
                <div class="filter-item tab-content4 col-12">
                  <h2 class="tab-title"> Foto</h2>
                  <p class="tab-text">Kamu bisa cek galeri foto berikut ya untuk melihat spesifikasi homestay. Kamu dapat menikmati indahnya pemandangan desa wisata kare pada pagi hari ataupun melihat suasa masyarakat desa wisaya kare di teras homestay sambil duduk-duduk.</p>
                  <div class="gx-gy gallery-mesonary">
                    <div class="grid-item">
                      <div class="gallery-img5">
                        <img src="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" alt="images">
                        <div class="gallery-content">
                          <a href="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" class="gallery-img"><i
                              class="fas fa-plus"></i></a>
                        </div>
                      </div>
                    </div>
                    <div class="grid-item">
                      <div class="gallery-img5">
                        <img src="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" alt="images">
                        <div class="gallery-content">
                          <a href="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" class="gallery-img"><i
                              class="fas fa-plus"></i></a>
                        </div>
                      </div>
                    </div>
                    <div class="grid-item">
                      <div class="gallery-img5">
                        <img src="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" alt="images">
                        <div class="gallery-content">
                          <a href="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" class="gallery-img"><i
                              class="fas fa-plus"></i></a>
                        </div>
                      </div>
                    </div>
                    <div class="grid-item">
                      <div class="gallery-img5">
                        <img src="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" alt="images">
                        <div class="gallery-content">
                          <a href="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" class="gallery-img"><i
                              class="fas fa-plus"></i></a>
                        </div>
                      </div>
                    </div>
                    <div class="grid-item">
                      <div class="gallery-img5">
                        <img src="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" alt="images">
                        <div class="gallery-content">
                          <a href="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" class="gallery-img"><i
                              class="fas fa-plus"></i></a>
                        </div>
                      </div>
                    </div>
                    <div class="grid-item">
                      <div class="gallery-img5">
                        <img src="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" alt="images">
                        <div class="gallery-content">
                          <a href="<?php echo base_url('assets/landingpage/img/gallery/gallery-3-9.jpg') ?>" class="gallery-img"><i
                              class="fas fa-plus"></i></a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <a href="<?php echo base_url('home/homestaycekout') ?>" class="vs-btn w-100 style4 mt-4">Pesan Sekarang</a>
      </div>
    </div>
    
</section>
<?php } ?>