<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">KETERANGAN HAPUS</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-keteranganhapus">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Keterangan Hapus</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-keteranganhapus table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">KETERANGAN HAPUS</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_keteranganhapus as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->keterangan_hapus; ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-keteranganhapus-<?php echo $row->id_mket_hapus; ?>" class="list-icons-item text-primary-600" title="Edit Keterangan"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapusketeranganhapus/' . $row->id_mket_hapus); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus keterangan?')" title="Hapus Keterangan"><i class="icon-trash"></i></a>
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

<div id="tambah-keteranganhapus" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahketeranganhapus'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Keterangan Hapus</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="keterangan_hapus">Keterangan Hapus</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="keterangan_hapus" name="keterangan_hapus">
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

<?php foreach ($dt_keteranganhapus as $row) { ?>
	<div id="edit-keteranganhapus-<?php echo $row->id_mket_hapus; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editketeranganhapus/' . $row->id_mket_hapus); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit Keterangan</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="keterangan_hapus">Keterangan Hapus</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="keterangan_hapus" name="keterangan_hapus" value="<?php echo $row->keterangan_hapus; ?>">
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