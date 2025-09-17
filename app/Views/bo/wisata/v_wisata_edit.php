<?php if (!empty($dt_wisata)) {
	foreach ($dt_wisata as $row) {
		$id_kategori = $row->id_kategori; ?>
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0">Formulir <?php echo $headertitle; ?></h5>
			</div>

			<div class="card-body border-top">
				<form action="<?php echo site_url('wisata/prosesedit/' . $row->id_wisata); ?>" method="post" enctype="multipart/form-data" id="swaform">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<input type="hidden" name="idx" value="<?= $row->id_wisata; ?>">
					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Kategori</label>
						<div class="col-lg-4">
							<select name="kategori" id="kategori" class="form-control form-control-select2" data-placeholder="Pilih kategori..." required>
								<option></option>
								<?php foreach ($dt_kategori as $kat) {
									if ($row->id_kategori == $kat->id_kategori) { ?>
										<option value="<?= $row->id_kategori; ?>" selected><?= $kat->nama_kategori; ?></option>
									<?php } else { ?>
										<option value="<?= $kat->id_kategori; ?>"><?= $kat->nama_kategori; ?></option>
								<?php }
								} ?>
							</select>
						</div>

						<label class="col-lg-2 col-form-label text-lg-end">Jenis</label>
						<div class="col-lg-4">
							<select name="jenis" id="jenis" class="form-control form-control-select2" data-placeholder="Pilih jenis..." required>
								<option></option>
								<?php foreach ($dt_jenis as $jns) {
									if ($row->id_jenis == $jns->id_jenis) { ?>
										<option value="<?= $row->id_jenis; ?>" selected><?= $jns->nama_jenis; ?></option>
									<?php } else { ?>
										<option value="<?= $jns->id_jenis; ?>"><?= $jns->nama_jenis; ?></option>
								<?php }
								} ?>
							</select>
						</div>
					</div>

					<div class="row mb-3" id="tgl_pendaftaran">
						<label class="col-lg-2 col-form-label text-lg-end">Tanggal Mulai Pendaftaran</label>
						<div class="col-lg-4">
							<input type="text" name="tgl_mulai_pendaftaran" value="<?= $row->tgl_mulai_pendaftaran; ?>" id="tgl_mulai_pendaftaran" class="form-control daterange-single">
						</div>

						<label class="col-lg-2 col-form-label text-lg-end">Tanggal Akhir Pendaftaran</label>
						<div class="col-lg-4">
							<input type="text" name="tgl_akhir_pendaftaran" value="<?= $row->tgl_akhir_pendaftaran; ?>" id="tgl_akhir_pendaftaran" class="form-control daterange-single">
						</div>

						<div class="mb-3"></div>

						<label class="col-lg-2 col-form-label text-lg-end">Tanggal Mulai Event</label>
						<div class="col-lg-4">
							<input type="text" name="tgl_event_mulai" value="<?= $row->tgl_event_mulai; ?>" id="tgl_event_mulai" class="form-control daterange-single">
						</div>

						<label class="col-lg-2 col-form-label text-lg-end">Tanggal Akhir Event</label>
						<div class="col-lg-4">
							<input type="text" name="tgl_event_selesai" value="<?= $row->tgl_event_selesai; ?>" id="tgl_event_selesai" class="form-control daterange-single">
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Nama Wisata</label>
						<div class="col-lg-10">
							<input type="text" name="nama_wisata" id="nama_wisata" value="<?= $row->nama_wisata; ?>" class="form-control" placeholder="Nama wisata" required>
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Deskripsi wisata</label>
						<div class="col-lg-10">
							<textarea rows="3" cols="3" name="deskripsi_wisata" id="deskripsi_wisata" class="form-control" placeholder="Deskripsi wisata"><?= $row->deskripsi_wisata; ?></textarea>
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Deskripsi Opsional</label>
						<div class="col-lg-10">
							<div class="row">
								<div class="col-lg-4">
									<input type="hidden" name="desk_id[]" id="desk_id">
									<input type="text" name="desk_label[]" id="desk_label" class="form-control" placeholder="Label (opsional)">
								</div>
								<div class="col-lg-7">
									<input type="text" name="desk_keterangan[]" id="desk_keterangan" class="form-control" placeholder="Keterangan (opsional)">
								</div>
								<div class="col-lg-1">
									<button type="button" class="btn btn-primary btn-icon" id="add_desk">
										<i class="ph-list-plus"></i>
									</button>
								</div>
							</div>

							<?php foreach ($dt_deskripsi as $desk) { ?>
								<div class="row mt-2">
									<div class="col-lg-4">
										<input type="hidden" name="desk_id[]" id="desk_id" value="<?= $desk->id_deskripsi; ?>">
										<input type="text" name="desk_label[]" id="desk_label" value="<?= $desk->desk_label; ?>" class="form-control" placeholder="Label (opsional)">
									</div>
									<div class="col-lg-7">
										<input type="text" name="desk_keterangan[]" id="desk_keterangan" value="<?= $desk->desk_keterangan; ?>" class="form-control" placeholder="Keterangan (opsional)">
									</div>
									<div class="col-lg-1">
										<button href="<?= site_url('wisata/hapusdeskripsi/' . $desk->id_deskripsi . '/' . $desk->id_wisata); ?>" type="button" class="btn btn-danger btn-icon" onclick="confirmdelete(event)">
											<i class="ph-x"></i>
										</button>
									</div>
								</div>
							<?php } ?>

							<div id="formdeskripsi"></div>
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Lokasi Wisata</label>
						<div class="col-lg-10">
							<input type="text" name="lokasi_wisata" id="lokasi_wisata" value="<?= $row->lokasi_wisata; ?>" class="form-control" placeholder="Lokasi wisata" required>
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Peta Lokasi</label>
						<div class="col-lg-10">
							<?= base64_decode($row->embedmaps); ?>
							<input type="text" name="embedmaps" id="embedmaps" class="form-control" placeholder="Embed peta google">
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">CP Wisata</label>
						<div class="col-lg-4">
							<input type="text" name="cp_wisata" id="cp_wisata" value="<?= $row->cp_wisata; ?>" class="form-control" placeholder="CP wisata" required>
						</div>

						<label class="col-lg-2 col-form-label text-lg-end">Email Wisata</label>
						<div class="col-lg-4">
							<input type="text" name="email_wisata" id="email_wisata" value="<?= $row->email_wisata; ?>" class="form-control" placeholder="Email wisata" required>
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Operasional</label>
						<div class="col-lg-4">
							<select name="operasional" id="operasional" class="form-control form-control-select2" data-placeholder="Pilih operasional" required>
								<option></option>
								<?php for ($i = 0; $i < 8; $i++) {
									if ($i == $row->operasional) { ?>
										<option value="<?= $row->operasional; ?>" selected>H+<?= $i; ?></option>
									<?php } else { ?>
										<option value="<?= $i; ?>">H+<?= $i; ?></option>
								<?php }
								} ?>
							</select>
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Fasilitas Wisata</label>
						<div class="col-lg-10">
							<select multiple="multiple" name="fasilitas[]" id="fasilitas" data-placeholder="Pilih fasilitas..." class="form-control form-control-select2-icons">
								<?php foreach ($dt_fasilitaswisata as $fsw) { ?>
									<option value="<?= $fsw->id_fasilitas; ?>" data-icon="<?= $fsw->icon; ?>" selected><?= $fsw->nama_fasilitas; ?></option>
								<?php } ?>
								<?php foreach ($dt_fasilitas as $fs) { ?>
									<option value="<?= $fs->id_fasilitas; ?>" data-icon="<?= $fs->icon; ?>"><?= $fs->nama_fasilitas; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Foto</label>
						<div class="col-lg-5">
							<?php if ($row->fotowisata != '') { ?>
								<img class="card-img-top img-fluid" src="<?= site_url('wisata/foto?name=wisata&id=' . $row->id_wisata . '&foto=' . $row->fotowisata); ?>" class="w-40px h-40px rounded-pill" alt="">
							<?php } ?>
						</div>
						<div class="col-lg-5">
							<input type="file" name="fotowisata" id="fotowisata" class="file-input">
							<div class="form-text text-muted">Accepted formats: gif, png, jpg. Max file size 2Mb</div>
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Thumbnail Foto</label>
						<div class="col-lg-5">
							<?php if ($row->thumb_fotowisata != '') { ?>
								<img class="card-img-top img-fluid" src="<?= site_url('wisata/foto?name=thumbwisata&id=' . $row->id_wisata . '&foto=' . $row->thumb_fotowisata); ?>" class="w-40px h-40px rounded-pill" alt="">
							<?php } ?>
						</div>
						<div class="col-lg-5">
							<input type="file" name="thumb_fotowisata" id="thumb_fotowisata" class="file-input">
							<div class="form-text text-muted">Accepted formats: gif, png, jpg. Max file size 2Mb</div>
						</div>
					</div>

					<div class="fw-bold border-bottom pb-2 mb-3">Pembayaran QRIS</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Merchant PAN</label>
						<div class="col-lg-10">
							<input type="text" name="merchantpan" id="merchantpan" value="<?= $row->merchantpan; ?>" class="form-control" placeholder="Merchant PAN QRIS">
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Merchant HashKey</label>
						<div class="col-lg-10">
							<input type="text" name="merchanthashkey" id="merchanthashkey" value="<?= $row->merchanthashkey; ?>" class="form-control" placeholder="Merchant HashKey QRIS">
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Terminal User</label>
						<div class="col-lg-10">
							<input type="text" name="terminaluser" id="terminaluser" value="<?= $row->terminaluser; ?>" class="form-control" placeholder="Terminal User QRIS">
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-lg-2 col-form-label text-lg-end">Store Label</label>
						<div class="col-lg-10">
							<input type="text" name="storelabel" id="storelabel" value="<?= $row->storelabel; ?>" class="form-control" placeholder="Storelabel QRIS">
						</div>
					</div>

					<div class="text-end">
						<button type="button" class="btn btn-primary" onclick="confirmsend()">Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
					</div>
				</form>
			</div>
		</div>
	<?php }
} else { ?>
	<div class="alert alert-danger alert-icon-start alert-dismissible fade show">
		<span class="alert-icon bg-danger text-white">
			<i class="ph-x-circle"></i>
		</span>
		<span class="fw-semibold">Maaf!</span> Data Tidak Ditemukan.
		<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
	</div>
<?php } ?>

<script>
	$(document).ready(function() {
		<?php if ($id_kategori == 1) { ?>
			$('#tgl_pendaftaran').show();
		<?php } else { ?>
			$('#tgl_pendaftaran').hide();
		<?php } ?>

		$('#kategori').on('change', function() {
			var val = $(this).val();
			if (val == 1) {
				$('#tgl_pendaftaran').show();
			} else {
				$('#tgl_pendaftaran').hide();
			}
		});
	});
</script>

<script>
	function confirmsend() {
		Swal.fire({
			title: 'Anda yakin data sudah benar?',
			text: "",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonText: 'Ya',
			cancelButtonText: 'Batal',
			reverseButtons: true
		}).then((result) => {
			if (result.isConfirmed) {
				$('#swaform').submit();
			}
		})
	}

	function confirmdelete(ev) {
		ev.preventDefault();
		var urlToRedirect = ev.currentTarget.getAttribute('href');
		Swal.fire({
			title: 'Anda yakin hapus data?',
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
</script>

<script type="text/javascript">
	$(document).ready(function() {
		var i = 1;
		$('#add_desk').click(function() {
			i++;
			$('#formdeskripsi').append('<div id="row' + i + '" class="row mt-2"><div class="col-lg-4"><input type="hidden" name="desk_id[]" id="desk_id"><input type="text" name="desk_label[]" id="desk_label" class="form-control" placeholder="Label (opsional)"></div><div class="col-lg-7"><input type="text" name="desk_keterangan[]" id="desk_keterangan" class="form-control" placeholder="Keterangan (opsional)"></div><div class="col-lg-1"><button type="button" class="btn btn-danger btn-icon btn_removedesk" id="' + i + '"><i class="ph-x"></i></button></div></div>');
		});

		$(document).on('click', '.btn_removedesk', function() {
			var button_id = $(this).attr("id");
			$('#row' + button_id + '').remove();
		});
	});
</script>