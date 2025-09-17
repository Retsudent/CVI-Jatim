<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?php echo $headertitle; ?></h5>
	</div>

	<div class="card-body border-top">
		<form action="<?php echo site_url('wisata/prosestambah'); ?>" method="post" enctype="multipart/form-data" id="swaform">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Kategori</label>
				<div class="col-lg-4">
					<select name="kategori" id="kategori" class="form-control form-control-select2" data-placeholder="Pilih kategori..." required>
						<option></option>
						<?php foreach ($dt_kategori as $row) { ?>
							<option value="<?= $row->id_kategori; ?>"><?= $row->nama_kategori; ?></option>
						<?php } ?>
					</select>
				</div>

				<label class="col-lg-2 col-form-label text-lg-end">Jenis</label>
				<div class="col-lg-4">
					<select name="jenis" id="jenis" class="form-control form-control-select2" data-placeholder="Pilih jenis..." required>
						<option></option>
						<?php foreach ($dt_jenis as $row) { ?>
							<option value="<?= $row->id_jenis; ?>"><?= $row->nama_jenis; ?></option>
						<?php } ?>
					</select>
				</div>
			</div>

			<div class="row mb-3" id="tgl_pendaftaran">
				<label class="col-lg-2 col-form-label text-lg-end">Tanggal Mulai Pendaftaran</label>
				<div class="col-lg-4">
					<input type="text" name="tgl_mulai_pendaftaran" id="tgl_mulai_pendaftaran" class="form-control daterange-single">
				</div>

				<label class="col-lg-2 col-form-label text-lg-end">Tanggal Akhir Pendaftaran</label>
				<div class="col-lg-4">
					<input type="text" name="tgl_akhir_pendaftaran" id="tgl_akhir_pendaftaran" class="form-control daterange-single">
				</div>
				<label class="col-lg-2 col-form-label text-lg-end">Tanggal Mulai Event</label>
				<div class="col-lg-4">
					<input type="text" name="tgl_event_mulai" id="tgl_event_mulai" class="form-control daterange-single">
				</div>

				<label class="col-lg-2 col-form-label text-lg-end">Tanggal Akhir Event</label>
				<div class="col-lg-4">
					<input type="text" name="tgl_event_selesai" id="tgl_event_selesai" class="form-control daterange-single">
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Nama Wisata</label>
				<div class="col-lg-10">
					<input type="text" name="nama_wisata" id="nama_wisata" class="form-control" placeholder="Nama wisata" required>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Deskripsi wisata</label>
				<div class="col-lg-10">
					<textarea rows="3" cols="3" name="deskripsi_wisata" id="deskripsi_wisata" class="form-control" placeholder="Deskripsi wisata"></textarea>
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

					<div id="formdeskripsi"></div>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Lokasi Wisata</label>
				<div class="col-lg-10">
					<input type="text" name="lokasi_wisata" id="lokasi_wisata" class="form-control" placeholder="Lokasi wisata" required>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Peta Lokasi</label>
				<div class="col-lg-10">
					<input type="text" name="embedmaps" id="embedmaps" class="form-control" placeholder="Embed peta google" required>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">CP Wisata</label>
				<div class="col-lg-4">
					<input type="text" name="cp_wisata" id="cp_wisata" class="form-control" placeholder="CP wisata" required>
				</div>

				<label class="col-lg-2 col-form-label text-lg-end">Email Wisata</label>
				<div class="col-lg-4">
					<input type="text" name="email_wisata" id="email_wisata" class="form-control" placeholder="Email wisata" required>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Operasional</label>
				<div class="col-lg-4">
					<select name="operasional" id="operasional" class="form-control form-control-select2" data-placeholder="Pilih operasional" required>
						<option></option>
						<?php for ($i = 0; $i < 8; $i++) { ?>
							<option value="<?= $i; ?>">H+<?= $i; ?></option>
						<?php } ?>
					</select>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Fasilitas Wisata</label>
				<div class="col-lg-10">
					<select multiple="multiple" name="fasilitas[]" id="fasilitas" data-placeholder="Pilih fasilitas..." class="form-control form-control-select2-icons">
						<?php foreach ($dt_fasilitas as $fs) { ?>
							<option value="<?= $fs->id_fasilitas; ?>" data-icon="<?= $fs->icon; ?>"><?= $fs->nama_fasilitas; ?></option>
						<?php } ?>
					</select>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Foto</label>
				<div class="col-lg-10">
					<input type="file" name="fotowisata" id="fotowisata" class="file-input" required>
					<div class="form-text text-muted">Accepted formats: gif, png, jpg. Max file size 2Mb</div>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Thumbnail Foto</label>
				<div class="col-lg-10">
					<input type="file" name="thumb_fotowisata" id="thumb_fotowisata" class="file-input" required>
					<div class="form-text text-muted">Accepted formats: gif, png, jpg. Max file size 2Mb</div>
				</div>
			</div>

			<div class="fw-bold border-bottom pb-2 mb-3">Pembayaran QRIS</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Merchant PAN</label>
				<div class="col-lg-10">
					<input type="text" name="merchantpan" id="merchantpan" class="form-control" placeholder="Merchant PAN QRIS">
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Merchant HashKey</label>
				<div class="col-lg-10">
					<input type="text" name="merchanthashkey" id="merchanthashkey" class="form-control" placeholder="Merchant HashKey QRIS">
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Terminal User</label>
				<div class="col-lg-10">
					<input type="text" name="terminaluser" id="terminaluser" class="form-control" placeholder="Terminal User QRIS">
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Store Label</label>
				<div class="col-lg-10">
					<input type="text" name="storelabel" id="storelabel" class="form-control" placeholder="Storelabel QRIS">
				</div>
			</div>

			<div class="text-end">
				<button type="button" class="btn btn-primary" onclick="confirmsend()">Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
			</div>
		</form>
	</div>
</div>

<script>
	$(document).ready(function() {
		$('#tgl_pendaftaran').hide();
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