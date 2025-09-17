<?php foreach ($dt_wisata as $row) {
	foreach ($dt_tarif as $trf) {
		$tarif = $trf->nominal_tarif;
	}
?>
	<section class="space-top space-extra-bottom">
		<div class="outer-wrap">
			<div class="filter-menu1 filter-menu-active wow fadeInUp wow-animated">
				<button class="tab-button active" data-filter=".tab-content1"><i class="fas fa-info-circle"></i>Informasi</button>
				<button class="tab-button" data-filter=".tab-content3"><i class="fas fa-map-marker-alt"></i>Lokasi</button>
			</div>
			<div class="container">
				<div class="shadow-content1">
					<div class="row">
						<div class="col-lg-12 col-md-12">
							<div class="filter-active tour-booking-active">
								<div class="filter-item tab-content1">
									<div class="row justify-content-between align-items-center">
										<div class="col-lg-6 col-md-6">
											<h2 class="tab-title"><?= $row->nama_wisata; ?></h2>
										</div>
										<div class="col-auto">
											<p class="tour-price"><strong style="color: var(--theme-color);"><?= number_to_currency($tarif, 'IDR', 'id_ID', 0); ?></strong> / Kamar / Malam</p>
										</div>
									</div>
									<div class="info-image">
										<div class="row justify-content-center vs-carousel homestay-image-content" data-slide-show="1" data-arrows="false" data-lg-slide-show="1" data-md-slide-show="1" data-sm-slide-show="1">
											<?php foreach ($dt_foto as $ft) { ?>
												<div class="col-xl-12 col-lg-12 col-sm-12">
													<div class="gallery-img5 homestay-image text-center">
														<img src="<?= site_url('home/foto?id=' . $ft->id_wisata . '&foto=' . $ft->nama_foto); ?>" loading="lazy" alt="images" class="w-100" style="margin-right: 0px!important;">
														<div class="gallery-content">
															<a href="<?= site_url('home/foto?id=' . $ft->id_wisata . '&foto=' . $ft->nama_foto); ?>" loading="lazy" class="gallery-img"><i class="fas fa-search"></i></a>
														</div>
													</div>
												</div>
											<?php } ?>
										</div>
									</div>
									<p><?= $row->deskripsi_wisata; ?></p>
									<table class="infolist">
										<?php foreach ($dt_deskripsi as $desk) { ?>
											<tr>
												<td class="info-heading"><?= $desk->desk_label; ?></td>
												<td class="info"><?= $desk->desk_keterangan; ?></td>
											</tr>
										<?php } ?>
										<tr>
											<td class="info-heading">Fasilitas</td>
											<td>
												<table class="sub-infolist">
													<tr>
														<?php foreach ($dt_fasilitas as $fs) { ?>
															<td class="info"><i class="<?= $fs->icon; ?>"></i> <?= $fs->nama_fasilitas; ?></td>
														<?php } ?>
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
										<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15814.350307910267!2d111.692003!3d-7.7273198!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e79b1cc36ef3f99%3A0x659f707e08823dfe!2sNirwana%20Wilis!5e0!3m2!1sid!2sid!4v1719676820315!5m2!1sid!2sid" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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