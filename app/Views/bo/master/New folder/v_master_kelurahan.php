<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA KELURAHAN</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-desa">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Desa</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-kecamatan table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">ID DESA</th>
							<th class="text-center">NAMA KELURAHAN</th>
							<th class="text-center">NAMA KECAMATAN</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_desa as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->id_desa; ?></td>
								<td class="font-w600"><?php echo $row->nama_desa; ?></td>
								<td class="font-w600"><?php echo $row->nama_kecamatan; ?></td>

								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-desa-<?php echo $row->id_desa; ?>" class="list-icons-item text-primary-600" title="Edit desa"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapusdesa/' . $row->id_desa); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus desa?')" title="Hapus desa"><i class="icon-trash"></i></a>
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

<div id="tambah-desa" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahdesa'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Kelurahan</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="kecamatan">Kecamatan</label>
						<div class="col-lg-8">
							<select class="form-control select-search" id="kecamatan" name="kecamatan" data-placeholder="Pilih kecamatan" required>
								<option></option>
								<?php foreach ($dt_kecamatan as $row) { ?>
									<option value="<?php echo $row->id_kecamatan; ?>"><?php echo $row->nama_kecamatan; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="desa">Nama Kelurahan</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="desa" name="desa">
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

<?php foreach ($dt_desa as $row) { ?>
	<div id="edit-desa-<?php echo $row->id_desa; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editdesa/' . $row->id_desa); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit Kelurahan</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="kecamatan">Kecamatan</label>
							<div class="col-lg-8">
								<select class="form-control select-search" id="kecamatan" name="kecamatan" data-placeholder="Pilih kecamatan" required>
									<option></option>
									<?php foreach ($dt_kecamatan as $kec) {
										if ($kec->id_kecamatan == $row->id_kecamatan) { ?>
											<option value="<?php echo $row->id_kecamatan; ?>" selected><?php echo $row->nama_kecamatan; ?></option>
										<?php } else { ?>
											<option value="<?php echo $kec->id_kecamatan; ?>"><?php echo $kec->nama_kecamatan; ?></option>
									<?php }
									} ?>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="desa">Nama Kelurahan</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="desa" name="desa" value="<?php echo $row->nama_desa; ?>">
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