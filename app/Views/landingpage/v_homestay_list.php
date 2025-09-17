<?php

use App\Models\Model_app;

$this->model_app = new Model_app;

?>
<section class="space-top space-extra-bottom">
	<div class="outer-wrap">
		<div class="container">
			<div class="shadow-content1">
				<div class="row">
					<div class="col-lg-12">
						<div class="row center-content-between align-items-center">
							<div class="col-md-12 col-lg-6 mt-4">
								<h2 class="tab-title">Pilihan Homestay</h2>
								<p class="tab-text mb-4">Curi Start Untuk Rencanakan Liburanmu, Booking Homestay Sekarang Lebih Hemat! </p>
							</div>
							<div class="col-md-12 col-lg-6 mt-2 mb-3">
								<div class="input-group flex-nowrap">
									<input type="text" class="form-control" id="searchData" placeholder="Cari" aria-label="Cari" aria-describedby="addon-wrapping" min="4">
									<button class="vs-btn style2 input-group-text border icon-btn" id="search"><i class="fa fa-search"></i></button>
								</div>
							</div>
						</div>
						<div id="result"></div>
						<div class="row filter-active tours-active" id="list">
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
									$namatarifwisata = 'Malam/Kamar';
								} else {
									$tarifwisata = '';
									$namatarifwisata = '';
								} ?>
								<div class="col-xl-4 col-lg-6 col-sm-6 filter-item hightTolow">
									<div class="package-style1">
										<div class="package-img destination-style1">
											<a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>"><img class="w-100" src="<?= base_url('home/foto?id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="<?= $row->nama_wisata; ?>"></a>
											<span class="destination-price"><?= $wisataaktif; ?></span>
										</div>
										<div class="package-content">
											<h3 class="package-title" style="text-overflow: ellipsis; width: 230px; white-space: nowrap; overflow:hidden;"><a href="<?php echo site_url('home/lihat/' . $row->id_wisata) ?>"><?= $row->nama_wisata; ?></a></h3>
											<p class="package-text" style="text-overflow: ellipsis; width: 230px; white-space: nowrap; overflow:hidden;"><?= $row->lokasi_wisata; ?></p>
											<div class="package-meta">
												<?php
												$dt_fasilitas = $this->model_app->getFasilitasWisata($id_wisata);
												foreach ($dt_fasilitas as $fs) {
													echo '<a href="#"><i class="' . $fs->icon . '"></i></a>';
												}
												?>
											</div>
											<div class="package-footer">
												<span class="package-price"><?= $tarifwisata; ?></span>
												<a class="tab-text"><?= $namatarifwisata; ?></a>
												<a href="<?php echo site_url('home/lihat/' . $row->id_wisata); ?>" class="vs-btn style4">Lihat</a>
											</div>
										</div>
									</div>
								</div>
							<?php } ?>
						</div>
						<?php if (isset($pagination)) { ?>
							<?= $pagination; ?>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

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
					url: "<?php echo base_url('home/get_wisata'); ?>",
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
						url: "<?php echo base_url('home/get_wisata'); ?>",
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

<!--==============================
	  Tours Area End
	==============================-->