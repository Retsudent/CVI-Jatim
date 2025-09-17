<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA KABUPATEN</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-kabupaten">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Kabupaten</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-kabupaten table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">NAMA PROVINSI</th>
							<th class="text-center">NAMA KABUPATEN</th>
							<th class="text-center">PUSAT PEMERINTAH</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_kabupaten as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->nama_provinsi; ?></td>
								<td class="font-w600"><?php echo $row->nama_kabupaten; ?></td>
								<td class="font-w600"><?php echo $row->pusat_pemerintah; ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-kabupaten-<?php echo $row->id_kabupaten; ?>" class="list-icons-item text-primary-600" title="Edit kabupaten"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapuskabupaten/' . $row->id_kabupaten); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus kabupaten?')" title="Hapus kabupaten"><i class="icon-trash"></i></a>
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

<div id="tambah-kabupaten" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahkabupaten'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Kabupaten</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="provinsi">Provinsi</label>
						<div class="col-lg-8">
							<select class="form-control select-search" id="provinsi" name="id_provinsi" data-placeholder="Pilih provinsi" required>
								<option></option>
								<?php foreach ($dt_provinsi as $row) { ?>
									<option value="<?php echo $row->id_provinsi; ?>"><?php echo $row->nama_provinsi; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="kabupaten">Nama Kabupaten</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="kabupaten" name="kabupaten">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="pemerintah">Pusat Pemerintah</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="pemerintah" name="pemerintah">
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

<?php foreach ($dt_kabupaten as $row) { ?>
	<div id="edit-kabupaten-<?php echo $row->id_kabupaten; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editkabupaten/' . $row->id_kabupaten); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit kabupaten</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="provinsi">Provinsi</label>
							<div class="col-lg-8">
								<select class="form-control select-search" id="provinsi" name="provinsi" data-placeholder="Pilih provinsi" required>
									<?php foreach ($dt_provinsi as $prov) {
										if ($prov->id_provinsi == $row->id_provinsi) { ?>
											<option value="<?php echo $row->id_provinsi; ?>" selected><?php echo $row->nama_provinsi; ?></option>
										<?php } else { ?>
											<option value="<?php echo $prov->id_provinsi; ?>"><?php echo $prov->nama_provinsi; ?></option>
									<?php }
									} ?>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="kabupaten">Nama Kabupaten</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="kabupaten" name="kabupaten" value="<?php echo $row->nama_kabupaten; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="pemerintah">Pusat Pemerintah</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="pemerintah" name="pemerintah" value="<?php echo $row->pusat_pemerintah; ?>">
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