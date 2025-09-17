<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA KECAMATAN</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-kecamatan">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Kecamatan</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-kecamatan table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">ID KECAMATAN</th>
							<th class="text-center">NAMA KECAMATAN</th>
							<th class="text-center">NAMA KABUPATEN</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_kecamatan as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->id_kecamatan; ?></td>
								<td class="font-w600"><?php echo $row->nama_kecamatan; ?></td>
								<td class="font-w600"><?php echo $row->nama_kabupaten; ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-kecamatan-<?php echo $row->id_kecamatan; ?>" class="list-icons-item text-primary-600" title="Edit kecamatan"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapuskecamatan/' . $row->id_kecamatan); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus kecamatan?')" title="Hapus kecamatan"><i class="icon-trash"></i></a>
									</div>
								</td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<div id="tambah-kecamatan" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahkecamatan'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Kecamatan</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="kabupaten">Kabupaten</label>
						<div class="col-lg-8">
							<select class="form-control select-search" id="kabupaten" name="kabupaten" data-placeholder="Pilih kabupaten" required>
								<option></option>
								<?php foreach ($dt_kabupaten as $row) { ?>
									<option value="<?php echo $row->id_kabupaten; ?>"><?php echo $row->nama_kabupaten; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="kecamatan">Nama kecamatan</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="kecamatan" name="kecamatan">
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-link" data-dismiss="modal">Tutup</button>
					<button type="submit" class="btn bg-info">Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<?php foreach ($dt_kecamatan as $row) { ?>
	<div id="edit-kecamatan-<?php echo $row->id_kecamatan; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editkecamatan/' . $row->id_kecamatan); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit Kecamatan</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="kabupaten">Kabupaten</label>
							<div class="col-lg-8">
								<select class="form-control select-search" id="kabupaten" name="kabupaten" data-placeholder="Pilih kabupaten" required>
									<option></option>
									<?php foreach ($dt_kabupaten as $kab) {
										if ($kab->id_kabupaten == $row->id_kabupaten) { ?>
											<option value="<?php echo $row->id_kabupaten; ?>" selected><?php echo $row->nama_kabupaten; ?></option>
										<?php } else { ?>
											<option value="<?php echo $kab->id_kabupaten; ?>"><?php echo $kab->nama_kabupaten; ?></option>
									<?php }
									} ?>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="kecamatan">Nama kecamatan</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="kecamatan" name="kecamatan" value="<?php echo $row->nama_kecamatan; ?>">
							</div>
						</div>
					</div>

					<div class="modal-footer">
						<button type="button" class="btn btn-link" data-dismiss="modal">Tutup</button>
						<button type="submit" class="btn bg-info">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php } ?>