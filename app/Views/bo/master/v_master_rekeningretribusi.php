<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">JENIS RETRIBUSI</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-retribusi">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Jenis Retribusi</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-jenisretribusi table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">KODE RETRIBUSI</th>
							<th class="text-center">NAMA RETRIBUSI</th>
							<th class="text-center">KODE OPD</th>
							<th class="text-center">NAMA OPD</th>
							<th class="text-center">TARGET</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_retribusi as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->kode_retribusi; ?></td>
								<td class="font-w600"><?php echo $row->nama_retribusi; ?></td>
								<td class="font-w600"><?php echo $row->kode_opd; ?></td>
								<td class="font-w600"><?php echo $row->nama_opd; ?></td>
								<td class="font-w600">Rp <?php echo number_format($row->target, 0, ",", "."); ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-retribusi-<?php echo $row->id_retribusi_rekening; ?>" class="list-icons-item text-primary-600" title="Edit jenis retribusi"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapusrekeningretribusi/' . $row->id_retribusi_rekening); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus jenis retribusi?')" title="Hapus jenis retribusi"><i class="icon-trash"></i></a>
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

<div id="tambah-retribusi" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahrekeningretribusi'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Jenis Retribusi</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="kode_retribusi">Kode Retribusi</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="kode_retribusi" name="kode_retribusi">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="nama_retribusi">Nama Retribusi</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="nama_retribusi" name="nama_retribusi">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="kode_opd">Kode OPD</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="kode_opd" name="kode_opd">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="nama_opd">Nama OPD</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="nama_opd" name="nama_opd">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="target">Target Retribusi</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="target" name="target">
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

<?php foreach ($dt_retribusi as $row) { ?>
	<div id="edit-retribusi-<?php echo $row->id_retribusi_rekening; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editrekeningretribusi/' . $row->id_retribusi_rekening); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit Jenis Retribusi</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="kode_retribusi">Kode Retribusi</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="kode_retribusi" name="kode_retribusi" value="<?php echo $row->kode_retribusi; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="nama_retribusi">Nama Retribusi</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="nama_retribusi" name="nama_retribusi" value="<?php echo $row->nama_retribusi; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="kode_opd">Kode OPD</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="kode_opd" name="kode_opd" value="<?php echo $row->kode_opd; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="nama_opd">Nama OPD</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="nama_opd" name="nama_opd" value="<?php echo $row->nama_opd; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="target">Target Retribusi</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="target" name="target" value="<?php echo $row->target; ?>">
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