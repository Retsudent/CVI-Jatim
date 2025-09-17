<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title"><?php echo strtoupper($headertitle); ?></h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-jenisor">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Jenis Objek Retribusi</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-jenisor table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">KODE JENIS</th>
							<th class="text-center">JENIS OBJEK RIBUSI</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_jenisor as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="text-center"><?php echo $row->kode_jenis_or; ?></td>
								<td><?php echo $row->jenis_or; ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-jenisor-<?php echo $row->id_jenis_or; ?>" class="list-icons-item text-primary-600" title="Edit jenis objek retribusi"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapusjenisor/' . $row->id_jenis_or); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus jenis objek retribusi?')" title="Hapus jenis objek retribusi"><i class="icon-trash"></i></a>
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

<div id="tambah-jenisor" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahjenisor'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Jenis Objek Retribusi</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="kode_jenis_or">Kode Jenis Objek Retribusi</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="kode_jenis_or" name="kode_jenis_or">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="jenis_or">Jenis Objek Retribusi</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="jenis_or" name="jenis_or">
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

<?php foreach ($dt_jenisor as $row) { ?>
	<div id="edit-jenisor-<?php echo $row->id_jenis_or; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editjenisor/' . $row->id_jenis_or); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit Jenis Objek Retribusi</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="kode_jenis_or">Kode Jenis Objek Retribusi</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="kode_jenis_or" name="kode_jenis_or" value="<?php echo $row->kode_jenis_or; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="jenis_or">Jenis Objek Retribusi</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="jenis_or" name="jenis_or" value="<?php echo $row->jenis_or; ?>">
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