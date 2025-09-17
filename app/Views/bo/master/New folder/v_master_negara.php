<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA NEGARA</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-negara">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Negara</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-negara table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">NAMA NEGARA</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_negara as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->nama_negara; ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-negara-<?php echo $row->id_negara; ?>" class="list-icons-item text-primary-600" title="Edit negara"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapusnegara/' . $row->id_negara); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus negara?')" title="Hapus negara"><i class="icon-trash"></i></a>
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

<div id="tambah-negara" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahnegara'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Negara</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="negara">Nama Negara</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="negara" name="negara">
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

<?php foreach ($dt_negara as $row) { ?>
	<div id="edit-negara-<?php echo $row->id_negara; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editnegara/' . $row->id_negara); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit Negara</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="negara">Nama Negara</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="negara" name="negara" value="<?php echo $row->nama_negara; ?>">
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