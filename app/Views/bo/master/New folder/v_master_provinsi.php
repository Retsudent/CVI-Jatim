<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA PROVINSI</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-provinsi">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Provinsi</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-provinsi table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">NAMA PROVINSI</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_provinsi as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->nama_provinsi; ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-provinsi-<?php echo $row->id_provinsi; ?>" class="list-icons-item text-primary-600" title="Edit provinsi"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapusprovinsi/' . $row->id_provinsi); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus provinsi?')" title="Hapus provinsi"><i class="icon-trash"></i></a>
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

<div id="tambah-provinsi" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahprovinsi'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Provinsi</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="provinsi">Nama Provinsi</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="provinsi" name="provinsi">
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

<?php foreach ($dt_provinsi as $row) { ?>
	<div id="edit-provinsi-<?php echo $row->id_provinsi; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editprovinsi/' . $row->id_provinsi); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit Provinsi</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="provinsi">Nama Provinsi</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="provinsi" name="provinsi" value="<?php echo $row->nama_provinsi; ?>">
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