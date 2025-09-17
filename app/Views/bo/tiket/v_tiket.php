<div class="card">
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?php echo strtoupper($headertitle); ?></h3>

		<div class="ms-sm-auto my-sm-auto">
			<?php if ($id == 1) { ?>
				<a href="#" data-bs-toggle="modal" data-bs-target="#tambah">
					<button type="button" class="btn btn-primary">
						<i class="ph-file-plus me-2"></i>
						Tambah
					</button>
				</a>
			<?php } ?>
		</div>

	</div>

	<div class="card-body">
		<div class="table-responsive">
			<table id="tabel-tiket" class="table table-striped table-hover">
				<thead>
					<tr>
						<th class="text-center">No</th>
						<th class="text-center">Tanggal</th>
						<th class="text-center">Wisata</th>
						<th class="text-center">Nama Lengkap</th>
						<th class="text-center">Nama Sapaan</th>
						<th class="text-center">Plat Nomor</th>
						<th class="text-center">Jumlah Orang</th>
						<th class="text-center">Nomor WhatsApp</th>
						<th class="text-center">Opsi</th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>
	</div>
</div>

<div id="tambah" class="modal fade" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Tambah <?= $headertitle; ?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>

			<form action="<?= site_url('tiket/tambahtiket'); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">
					<div class="row mb-3">
						<label class="col-form-label col-sm-2 text-lg-end">Event</label>
						<div class="col-sm-10">
							<select id="idx_wisata" name="idx_wisata" class="form-control form-control-select2" required>
								<option value="">Silahkan Pilih</option>
								<?php foreach ($dt_wisata as $wisata) { ?>
									<option value="<?= $wisata->id_wisata; ?>"><?= $wisata->nama_wisata; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-form-label col-sm-2 text-lg-end">Nama Lengkap</label>
						<div class="col-sm-10">
							<input type="text" id="nama_lengkap" name="nama_lengkap" value="-" class="form-control" required>
						</div>
					</div>
					<div class="row mb-3">
						<label class="col-form-label col-sm-2 text-lg-end">Nama Sapaan</label>
						<div class="col-sm-10">
							<input type="text" id="nama_sapaan" name="nama_sapaan" value="-" class="form-control" required>
						</div>
					</div>
					<div class="row mb-3">
						<label class="col-form-label col-sm-2 text-lg-end">Alamat Lengkap</label>
						<div class="col-sm-10">
							<input type="text" id="alamat" name="alamat" value="-" class="form-control" required>
						</div>
					</div>
					<div class="row mb-3">
						<label class="col-form-label col-sm-2 text-lg-end">Nomor WhatsApp</label>
						<div class="col-sm-10">
							<input type="text" id="no_whatsapp" name="no_whatsapp" value="-" class="form-control" required>
						</div>
					</div>
					<div class="row mb-3">
						<label class="col-form-label col-sm-2 text-lg-end">Nomor Plat Kendaraan</label>
						<div class="col-sm-10">
							<input type="text" id="no_plat" name="no_plat" class="form-control" required>
						</div>
					</div>
					<div class="row mb-3">
						<label class="col-form-label col-sm-2 text-lg-end">Jumlah Peserta Dewasa</label>
						<div class="col-sm-10">
							<select name="jml_dewasa" id="jml_dewasa" class="form-control form-control-select2" required>
								<option value="">Silahkan Pilih</option>
								<option value="0">0 Orang</option>
								<option value="1">1 Orang</option>
								<option value="2">2 Orang</option>
								<option value="3">3 Orang</option>
								<option value="4">4 Orang</option>
								<option value="5">5 Orang</option>
							</select>
						</div>
					</div>
					<div class="row mb-3">
						<label class="col-form-label col-sm-2 text-lg-end">Jumlah Peserta Anak anak</label>
						<div class="col-sm-10">
							<select name="jml_anak" id="jml_anak" class="form-control form-control-select2" required>
								<option value="">Silahkan Pilih</option>
								<option value="0">0 Anak</option>
								<option value="1">1 Anak</option>
								<option value="2">2 Anak</option>
								<option value="3">3 Anak</option>
								<option value="4">4 Anak</option>
								<option value="5">5 Anak</option>
							</select>
						</div>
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

<?php foreach ($dt_tiket as $tiket) { ?>
	<div id="edit-<?= $tiket->id_tiket; ?>" class="modal fade" tabindex="-1">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">
						<i class="ph-file-plus me-2"></i>
						Edit <?= $headertitle; ?>
					</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>

				<form action="<?= site_url('tiket/edittiket/' . $tiket->id_tiket); ?>" class="form-horizontal" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<input type="hidden" name="idx_tiket" value="<?= $tiket->idx_tiket; ?>">
					<div class="modal-body">
						<div class="row mb-3">
							<label class="col-form-label col-sm-2 text-lg-end">Event</label>
							<div class="col-sm-10">
								<select id="idx_wisata" name="idx_wisata" class="form-control form-control-select2" required>
									<option value="">Silahkan Pilih</option>
									<?php foreach ($dt_wisata as $wisata) { ?>
										<?php if ($wisata->id_wisata == $tiket->id_wisata) { ?>
											<option value="<?= $wisata->id_wisata; ?>" selected><?= $wisata->nama_wisata; ?></option>
										<?php } else { ?>
											<option value="<?= $wisata->id_wisata; ?>"><?= $wisata->nama_wisata; ?></option>
										<?php } ?>
									<?php } ?>
								</select>
							</div>
						</div>

						<div class="row mb-3">
							<label class="col-form-label col-sm-2 text-lg-end">Nama Lengkap</label>
							<div class="col-sm-10">
								<input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= $tiket->customer; ?>" class="form-control" required>
							</div>
						</div>
						<div class="row mb-3">
							<label class="col-form-label col-sm-2 text-lg-end">Nama Sapaan</label>
							<div class="col-sm-10">
								<input type="text" id="nama_sapaan" name="nama_sapaan" value="<?= $tiket->nama_sapaan; ?>" class="form-control" required>
							</div>
						</div>
						<div class="row mb-3">
							<label class="col-form-label col-sm-2 text-lg-end">Alamat Lengkap</label>
							<div class="col-sm-10">
								<input type="text" id="alamat" name="alamat" value="<?= $tiket->alamat; ?>" class="form-control" required>
							</div>
						</div>
						<div class="row mb-3">
							<label class="col-form-label col-sm-2 text-lg-end">Nomor WhatsApp</label>
							<div class="col-sm-10">
								<input type="text" id="no_whatsapp" name="no_whatsapp" value="<?= $tiket->no_whatsapp; ?>" class="form-control" required>
							</div>
						</div>
						<div class="row mb-3">
							<label class="col-form-label col-sm-2 text-lg-end">Nomor Plat Kendaraan</label>
							<div class="col-sm-10">
								<input type="text" id="no_plat" name="no_plat" value="<?= $tiket->no_plat; ?>" class="form-control" required>
							</div>
						</div>
						<div class="row mb-3">
							<label class="col-form-label col-sm-2 text-lg-end">Jumlah Peserta Dewasa</label>
							<div class="col-sm-10">
								<select name="jml_dewasa" id="jml_dewasa" class="form-control form-control-select2" required>
									<option value="">Silahkan Pilih</option>
									<option value="0" <?= ($tiket->jml_dewasa == 0) ? 'selected' : ''; ?>>0 Orang</option>
									<option value="1" <?= ($tiket->jml_dewasa == 1) ? 'selected' : ''; ?>>1 Orang</option>
									<option value="2" <?= ($tiket->jml_dewasa == 2) ? 'selected' : ''; ?>>2 Orang</option>
									<option value="3" <?= ($tiket->jml_dewasa == 3) ? 'selected' : ''; ?>>3 Orang</option>
									<option value="4" <?= ($tiket->jml_dewasa == 4) ? 'selected' : ''; ?>>4 Orang</option>
									<option value="5" <?= ($tiket->jml_dewasa == 5) ? 'selected' : ''; ?>>5 Orang</option>
								</select>
							</div>
						</div>
						<div class="row mb-3">
							<label class="col-form-label col-sm-2 text-lg-end">Jumlah Peserta Anak anak</label>
							<div class="col-sm-10">
								<select name="jml_anak" id="jml_anak" class="form-control form-control-select2" required>
									<option value="">Silahkan Pilih</option>
									<option value="0" <?= ($tiket->jml_anak == 0) ? 'selected' : ''; ?>>0 Anak</option>
									<option value="1" <?= ($tiket->jml_anak == 1) ? 'selected' : ''; ?>>1 Anak</option>
									<option value="2" <?= ($tiket->jml_anak == 2) ? 'selected' : ''; ?>>2 Anak</option>
									<option value="3" <?= ($tiket->jml_anak == 3) ? 'selected' : ''; ?>>3 Anak</option>
									<option value="4" <?= ($tiket->jml_anak == 4) ? 'selected' : ''; ?>>4 Anak</option>
									<option value="5" <?= ($tiket->jml_anak == 5) ? 'selected' : ''; ?>>5 Anak</option>
								</select>
							</div>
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
<?php } ?>

<script>
	$(document).ready(function() {

		function initSelect2(modal) {
			$(".form-control-select2", modal).select2({
				dropdownParent: modal,
			});
		}

		$("#tambah").on("shown.bs.modal", function() {
			initSelect2(this);
		});

		tabel = $('#tabel-tiket').DataTable({
			processing: true,
			serverSide: true,
			ajax: {
				url: '<?php echo base_url('tiket/get_tabletiket/' . $id); ?>',
				data: function(d) {
					//d.tanggal = $('#tanggal').val();
				}
			},
			order: [],
			columnDefs: [{
					targets: '_all', // atau bisa pakai angka kolom: [0, 1, 2]
					className: 'text-center' // pastikan class ini ada di CSS (Bootstrap)
				}, {
					targets: -1,
					orderable: false
				}, //target -1 means last column
			]
		});

		$('#tanggal').change(function(event) {
			tabel.ajax.reload();
		});
	});
</script>