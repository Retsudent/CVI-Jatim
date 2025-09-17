<?php

use App\Models\Model_app;

$this->model_app = new Model_app;

foreach ($dt_wisata as $row) {
	$id_wisata = $row->id_wisata;
	$dt_tarifheader = $this->model_app->getTarifwisataStart($id_wisata);
	if (!empty($dt_tarifheader)) {
		foreach ($dt_tarifheader as $trf) {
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
											<p class="tour-price"><?= $namatarifwisata; ?> <strong style="color: var(--theme-color);"><?= $tarifwisata ?></strong></p>
										</div>
									</div>
									<div class="info-image">
										<div class="row justify-content-center vs-carousel homestay-image-content" data-slide-show="1" data-arrows="false" data-lg-slide-show="1" data-md-slide-show="1" data-sm-slide-show="1">

											<div class="col-xl-12 col-lg-12 col-sm-12">
												<div class="gallery-img5 homestay-image text-center">
													<img src="<?= site_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->fotowisata); ?>" alt="images" class="w-100" style="margin-right: 0px!important;" loading="lazy">
													<div class="gallery-content">
														<a href="<?= site_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->fotowisata); ?>" class="gallery-img"><i class="fas fa-search" loading="lazy"></i></a>
													</div>
												</div>
											</div>

											<?php foreach ($dt_foto as $ft) { ?>
												<div class="col-xl-12 col-lg-12 col-sm-12">
													<div class="gallery-img5 homestay-image text-center">
														<img src="<?= site_url('home/foto?id=' . $ft->id_wisata . '&foto=' . $ft->nama_foto); ?>" alt="images" class="w-100" style="margin-right: 0px!important;" loading="lazy">
														<div class="gallery-content">
															<a href="<?= site_url('home/foto?id=' . $ft->id_wisata . '&foto=' . $ft->nama_foto); ?>" class="gallery-img" loading="lazy"><i class="fas fa-search"></i></a>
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
										<?php if (!empty($dt_fasilitas)) { ?>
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
										<?php } ?>
										<?php if (!empty($dt_tarif)) { ?>
											<tr>
												<td class="info-heading">Tarif Harga <?= $row->nama_kategori; ?></td>
												<td></td>
											</tr>
											<?php foreach ($dt_tarif as $tr) { ?>
												<tr>
													<td class="info-heading"><?= $tr->nama_tarif; ?></td>
													<td class="info-heading"><?= number_to_currency($tr->nominal_tarif, 'IDR', 'id_ID', 0); ?></td>
												</tr>
												<?php if ($tr->max_pax > 0) { ?>
													<tr>
														<td class="info-heading">Jumlah <?= $tr->satuan_pax; ?></td>
														<td class="info-heading"><?= $tr->max_pax . ' ' . $tr->satuan_pax; ?></td>
													</tr>
										<?php }
											}
										} ?>
									</table>
								</div>

								<div class="filter-item tab-content3 col-12">
									<h2 class="tab-title">Lokasi <?= $row->nama_wisata; ?></h2>
									<p class="tab-text">Jika kamu binung lokasi <?= $row->nama_wisata; ?>, kamu bisa cek google maps berikut ya biar ngga tersesat.</p>
									<div class="google-map">
										<?= base64_decode($row->embedmaps); ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php if ($row->aktif == 1) {
					if ($row->merchantpan != '-' && $row->merchantpan != '') { ?>
						<a href="<?php echo base_url('home/checkout/' . $row->id_wisata); ?>" class="vs-btn w-100 style4 mt-4">Pesan Sekarang</a>
				<?php }
				} ?>
			</div>
		</div>
	</section>
<?php } ?>