<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA KATEGORI RETRIBUSI</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-kategori">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Kategori</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-kategori table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">NO KATEGORI</th>
							<th class="text-center">NAMA KATEGORI RETRIBUSI</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_kategori as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->no_kategori; ?></td>
								<td class="font-w600"><?php echo $row->nama_kategori; ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-kategori-<?php echo $row->id_kategori; ?>" class="list-icons-item text-primary-600" title="Edit kategori retribusi"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapuskategori/' . $row->id_kategori); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus kategori retribusi?')" title="Hapus kategori retribusi"><i class="icon-trash"></i></a>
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

<div id="tambah-kategori" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahkategoriretribusi'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Kategori</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="no_kategori">No Kategori</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="no_kategori" name="no_kategori">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="kategori">Nama Kategori</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="kategori" name="kategori">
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

<?php foreach ($dt_kategori as $row) { ?>
	<div id="edit-kategori-<?php echo $row->id_kategori; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editkategoriretribusi/' . $row->id_kategori); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit Kategori</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="no_kategori">No Kategori</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="no_kategori" name="no_kategori" value="<?php echo $row->no_kategori; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="kategori">Nama Kategori</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="kategori" name="kategori" value="<?php echo $row->nama_kategori; ?>">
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