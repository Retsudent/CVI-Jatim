<?php
$admin = session()->get('akses') == 1;
$opdesa = session()->get('akses') == 2;
$admwisata = session()->get('akses') == 3;
foreach ($dt_wisata as $row) {
	$id = $row->id_wisata;
	$aktif = $row->aktif;
?>
	<div class="card">
		<div class="card-header">
			<h5 class="mb-0"><?= strtoupper($row->nama_jenis); ?> <?= strtoupper($row->nama_wisata); ?></h5>
		</div>

		<div class="card-body border-top">
			<div class="text-center mb-3">
				<?php if ($row->aktif == 1) { ?>
					<a href="<?= site_url('wisata/statuswisata/0/' . $row->id_wisata); ?>" onclick="confirmtutup(event)">
						<button type="button" class="btn btn-danger btn-labeled btn-labeled-start btn-sm">
							<span class="btn-labeled-icon bg-black bg-opacity-20">
								<i class="ph-lock-key ph-lg"></i>
							</span>
							Tutup Wisata
						</button>
					</a>
				<?php } else { ?>
					<a href="<?= site_url('wisata/statuswisata/1/' . $row->id_wisata); ?>" onclick="confirmbuka(event)">
						<button type="button" class="btn btn-success btn-labeled btn-labeled-start btn-sm">
							<span class="btn-labeled-icon bg-black bg-opacity-20">
								<i class="ph-lock-key-open ph-lg"></i>
							</span>
							Buka Wisata
						</button>
					</a>
				<?php } ?>
				<?php if ($admin || $opdesa) { ?>
					<a href="<?= site_url('wisata/edit/' . $row->id_wisata); ?>">
						<button type="button" class="btn btn-warning btn-labeled btn-labeled-start btn-sm">
							<span class="btn-labeled-icon bg-black bg-opacity-20">
								<i class="ph-pen ph-lg"></i>
							</span>
							Edit
						</button>
					</a>
				<?php }
				if ($admin) { ?>
					<a href="<?= site_url('wisata/hapus/' . $row->id_wisata); ?>">
						<button type="button" class="btn btn-danger btn-labeled btn-labeled-start btn-sm">
							<span class="btn-labeled-icon bg-black bg-opacity-20">
								<i class="ph-trash ph-lg"></i>
							</span>
							Hapus
						</button>
					</a>
				<?php } ?>
			</div>

			<?php if ($row->aktif == 0) { ?>
				<div class="alert bg-danger text-white alert-icon-start alert-dismissible fade show border-0">
					<span class="alert-icon bg-black bg-opacity-20">
						<i class="ph-x-circle"></i>
					</span>
					<span class="fw-semibold">WISATA TUTUP</span>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
				</div>
			<?php } ?>

			<div class="row">
				<div class="col-sm-8">
					<div class="table-responsive">
						<table class="table table-xs table-bordered">
							<tr>
								<td class="fw-semibold">Kategori</td>
								<td><?= $row->nama_kategori; ?></td>
							</tr>

							<tr>
								<td class="fw-semibold">Jenis</td>
								<td><?= $row->nama_jenis; ?></td>
							</tr>

							<tr>
								<td class="fw-semibold">Nama</td>
								<td><?= $row->nama_wisata; ?></td>
							</tr>
							<tr>
								<td class="fw-semibold">Deskripsi</td>
								<td><?= $row->deskripsi_wisata; ?></td>
							</tr>

							<?php foreach ($dt_deskripsi as $desk) { ?>
								<tr>
									<td class="fw-semibold"><?= $desk->desk_label; ?></td>
									<td><?= $desk->desk_keterangan; ?></td>
								</tr>
							<?php } ?>
							<?php if (!empty($dt_fasilitas)) { ?>
								<tr>
									<td class="fw-semibold">Fasilitas</td>
									<td>
										<?php foreach ($dt_fasilitas as $fs) {
											echo '<i class="' . $fs->icon . '"></i> ' . $fs->nama_fasilitas . '<br/>';
										} ?>
									</td>
								</tr>
							<?php } ?>
							<tr>
								<td class="fw-semibold">Lokasi</td>
								<td><?= $row->lokasi_wisata; ?></td>
							</tr>
							<tr>
								<td class="fw-semibold">Peta</td>
								<td><?= base64_decode($row->embedmaps); ?></td>
							</tr>
							<tr>
								<td class="fw-semibold">Kontak</td>
								<td><?= $row->cp_wisata; ?></td>
							</tr>
							<tr>
								<td class="fw-semibold">Email</td>
								<td><?= $row->email_wisata; ?></td>
							</tr>
							<tr>
								<td class="fw-semibold">Operasional</td>
								<td>H+<?= $row->operasional; ?></td>
							</tr>
							<tr>
								<td class="fw-semibold" colspan="2">DATA PEMBAYARAN QRIS</td>
							</tr>
							<tr>
								<td class="fw-semibold">Merchant PAN</td>
								<td><?= $row->merchantpan; ?></td>
							</tr>
							<tr>
								<td class="fw-semibold">Merchant Hashkey</td>
								<td><?= $row->merchanthashkey; ?></td>
							</tr>
							<tr>
								<td class="fw-semibold">Terminal User</td>
								<td><?= $row->terminaluser; ?></td>
							</tr>
							<tr>
								<td class="fw-semibold">Store Label</td>
								<td><?= $row->storelabel; ?></td>
							</tr>
						</table>
					</div>
				</div>

				<div class="col-sm-4">
					<div class="table-responsive">
						<table class="table table-xs table-bordered">
							<tr>
								<td class="fw-semibold" colspan="2">FOTO</td>
							</tr>
							<tr>
								<td colspan="2">
									<?php if ($row->fotowisata != '') { ?>
										<div class="card-img-actions m-1">
											<img class="card-img img-fluid" src="<?= site_url('wisata/foto?name=wisata&id=' . $row->id_wisata . '&foto=' . $row->fotowisata); ?>" alt="">
											<div class="card-img-actions-overlay card-img">
												<a href="<?= site_url('wisata/foto?name=wisata&id=' . $row->id_wisata . '&foto=' . $row->fotowisata); ?>" class="btn btn-outline-white btn-icon rounded-pill" data-bs-popup="lightbox" data-gallery="">
													<i class="ph-file-search"></i>
												</a>
											</div>
										</div>
									<?php } ?>
								</td>
							</tr>
							<tr>
								<td class="fw-semibold" colspan="2">THUMBNAIL</td>
							</tr>
							<tr>
								<td colspan="2">
									<?php if ($row->thumb_fotowisata != '') { ?>
										<div class="card-img-actions m-1">
											<img class="card-img img-fluid" src="<?= site_url('wisata/foto?name=wisata&id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" alt="">
											<div class="card-img-actions-overlay card-img">
												<a href="<?= site_url('wisata/foto?name=wisata&id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" class="btn btn-outline-white btn-icon rounded-pill" data-bs-popup="lightbox" data-gallery="">
													<i class="ph-file-search"></i>
												</a>
											</div>
										</div>
									<?php } ?>
								</td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
			<h5 class="py-sm-3 mb-sm-auto">FOTO WISATA</h5>
			<div class="ms-sm-auto my-sm-auto">
				<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addfoto">
					<i class="ph-file-plus me-2"></i>
					Tambah
				</button>
			</div>
		</div>

		<div class="card-body border-top">
			<?php if (isset($dt_foto)) { ?>
				<div class="row">
					<?php foreach ($dt_foto as $row) { ?>
						<div class="col-sm-6 col-lg-3">
							<div class="card">
								<div class="card-img-actions m-1">
									<img class="card-img img-fluid" src="<?= site_url('wisata/foto?id=' . $row->id_wisata . '&foto=' . $row->nama_foto); ?>" alt="">
									<div class="card-img-actions-overlay card-img">
										<a href="<?= site_url('wisata/foto?id=' . $row->id_wisata . '&foto=' . $row->nama_foto); ?>" class="btn btn-outline-white btn-icon rounded-pill" data-bs-popup="lightbox" data-gallery="">
											<i class="ph-file-search"></i>
										</a>

										<a href="<?= site_url('wisata/hapusfoto?id=' . $row->id_foto . '&idw=' . $row->id_wisata . '&foto=' . $row->nama_foto); ?>" class="btn btn-outline-white btn-icon rounded-pill ms-2">
											<i class="ph-trash"></i>
										</a>
									</div>
								</div>
							</div>
						</div>
					<?php } ?>
				</div>
			<?php } else { ?>
				Data foto tidak ditemukan
			<?php } ?>
		</div>
	</div>

	<div id="addfoto" class="modal fade" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">
						<i class="ph-file-plus me-2"></i>
						Tambah Foto
					</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>

				<form action="<?= site_url('wisata/tambahfoto?id=' . $id . '&rdr=' . urlencode(uri_string())); ?>" class="form-horizontal" enctype="multipart/form-data" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-body">
						<div class="row mb-1">
							<input type="file" name="fotowisata" id="fotowisata" class="file-input" required>
							<div class="form-text text-muted">Accepted formats: gif, png, jpg. Max file size 2Mb</div>
						</div>
					</div>

					<div class="modal-footer">
						<button type="button" class="btn btn-link" data-bs-dismiss="modal">Tutup</button>
						<button type="submit" class="btn btn-primary">Proses</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
			<h5 class="py-sm-3 mb-sm-auto">DATA PETUGAS</h5>
			<div class="ms-sm-auto my-sm-auto">
				<a href="<?php echo site_url('wisata/tambahpetugas/' . $row->id_wisata); ?>">
					<button type="button" class="btn btn-primary">
						<i class="ph-file-plus me-2"></i>
						Tambah
					</button>
				</a>
			</div>
		</div>

		<table class="table datatable-master5">
			<thead>
				<tr>
					<th></th>
					<th>Akses</th>
					<th>Nama</th>
					<th>Alamat</th>
					<th>Telp</th>
					<th class="text-center">Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$no = 1;
				foreach ($dt_petugas as $row) {
				?>
					<tr>
						<td class="text-center"><?= $no++; ?></td>
						<td><?= $row->nama_akses; ?></td>
						<td><?= $row->nama_petugas; ?></td>
						<td><?= $row->alamat_petugas; ?></td>
						<td><?= $row->telp_petugas; ?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="<?= site_url('wisata/hapuspetugas?id=' . $row->id_wisatauser . '&rdr=' . urlencode(uri_string())); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
									<i class="ph-trash"></i>
								</a>
							</div>
						</td>
					</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>

	<div class="card">
		<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
			<h5 class="py-sm-3 mb-sm-auto">DATA TARIF WISATA</h5>
			<div class="ms-sm-auto my-sm-auto">
				<a href="<?php echo site_url('wisata/tambahtarif?id=' . $id . '&rdr=' . urlencode(uri_string())); ?>">
					<button type="button" class="btn btn-primary">
						<i class="ph-file-plus me-2"></i>
						Tambah
					</button>
				</a>
			</div>
		</div>

		<table class="table datatable-master3">
			<thead>
				<tr>
					<th></th>
					<th>Nama Tarif</th>
					<th>Tarif</th>
					<th class="text-center">Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$no = 1;
				foreach ($dt_tarif as $row) {
				?>
					<tr>
						<td class="text-center"><?= $no++; ?></td>
						<td><?= $row->nama_tarif; ?></td>
						<td><?= number_to_currency($row->nominal_tarif, 'IDR', 'id_ID', 0); ?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="<?= site_url('wisata/edittarif?idw=' . $row->id_wisata . '&id=' . $row->id_tarif . '&rdr=' . urlencode(uri_string())); ?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit">
									<i class="ph-pen"></i>
								</a>
								<a href="<?= site_url('wisata/hapustarif?id=' . $row->id_tarif . '&rdr=' . urlencode(uri_string())); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="confirmdelete(event)">
									<i class="ph-trash"></i>
								</a>
							</div>
						</td>
					</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>

<?php } ?>

<script>
	function confirmdelete(ev) {
		ev.preventDefault();
		var urlToRedirect = ev.currentTarget.getAttribute('href');
		Swal.fire({
			title: 'Anda yakin akan menghapus data?',
			text: "",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonText: 'Ya',
			cancelButtonText: 'Batal',
			reverseButtons: true
		}).then((result) => {
			if (result.isConfirmed) {
				window.location.href = urlToRedirect;
			}
		})
	}

	<?php if ($aktif == 1) { ?>

		function confirmtutup(ev) {
			ev.preventDefault();
			var urlToRedirect = ev.currentTarget.getAttribute('href');
			Swal.fire({
				title: 'Anda yakin menutup wisata?',
				text: "",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Ya',
				cancelButtonText: 'Batal',
				reverseButtons: true
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href = urlToRedirect;
				}
			})
		}
	<?php } else { ?>

		function confirmbuka(ev) {
			ev.preventDefault();
			var urlToRedirect = ev.currentTarget.getAttribute('href');
			Swal.fire({
				title: 'Anda yakin membuka wisata?',
				text: "",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Ya',
				cancelButtonText: 'Batal',
				reverseButtons: true
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href = urlToRedirect;
				}
			})
		}
	<?php } ?>
</script>