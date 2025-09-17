<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA JENIS RETRIBUSI</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-jenis">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah jenis</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-jenisretribusi table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">KATEGORI</th>
							<th class="text-center">JENIS RETRIBUSI</th>
							<th class="text-center">SATUAN</th>
							<th class="text-center">KELAS</th>
							<th class="text-center">TARIF RETRIBUSI</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_jenis as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->nama_kategori; ?></td>
								<td class="font-w600"><?php echo $row->jenis; ?></td>
								<td class="font-w600"><?php echo $row->satuan; ?></td>
								<td class="font-w600"><?php echo $row->kelas; ?></td>
								<td class="font-w600"><?php echo $row->mretribusi; ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-jenis-<?php echo $row->id_jenis; ?>" class="list-icons-item text-primary-600" title="Edit jenis retribusi"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapusjenis/' . $row->id_jenis); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus jenis retribusi?')" title="Hapus jenis"><i class="icon-trash"></i></a>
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

<div id="tambah-jenis" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahjenisretribusi'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Jenis Retribusi</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="kategori">Kategori Retribusi</label>
						<div class="col-lg-8">
							<select class="form-control select-search" id="kategori" name="kategori" data-placeholder="Pilih kategori retribusi" required>
								<option></option>
								<?php foreach ($dt_kategori as $row) { ?>
									<option value="<?php echo $row->id_kategori; ?>"><?php echo $row->nama_kategori; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="jenis">Jenis Retribusi</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="jenis" name="jenis">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="satuan">Satuan</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="satuan" name="satuan">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="kelas">Kelas</label>
						<div class="col-lg-8">
							<select class="form-control select-search" id="kelas" name="kelas" data-placeholder="Pilih kelas" required>
								<option></option>
								<?php foreach ($dt_kelas as $row) { ?>
									<option value="<?php echo $row->nama_kelas; ?>"><?php echo $row->nama_kelas; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="retribusi">Retribusi</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="retribusi" name="retribusi">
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

<?php foreach ($dt_jenis as $row) { ?>
	<div id="edit-jenis-<?php echo $row->id_jenis; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editjenisretribusi/' . $row->id_jenis); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit Jenis Retribusi</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="kategori">Kategori Retribusi</label>
							<div class="col-lg-8">
								<select class="form-control select-search" id="kategori" name="kategori" data-placeholder="Pilih kategori retribusi" required>
									<option></option>
									<?php foreach ($dt_kategori as $kat) {
										if ($kat->id_kategori == $row->id_kategori) { ?>
											<option value="<?php echo $row->id_kategori; ?>" selected><?php echo $row->nama_kategori; ?></option>
										<?php } else { ?>
											<option value="<?php echo $kat->id_kategori; ?>"><?php echo $kat->nama_kategori; ?></option>
									<?php }
									} ?>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="jenis">Jenis Retribusi</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="jenis" name="jenis" value="<?php echo $row->jenis; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="satuan">Satuan</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="satuan" name="satuan" value="<?php echo $row->satuan; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="kelas">Kelas</label>
							<div class="col-lg-8">
								<select class="form-control select-search" id="kelas" name="kelas" data-placeholder="Pilih kelas">
									<option></option>
									<?php foreach ($dt_kelas as $klas) {
										if ($klas->nama_kelas == $row->kelas) { ?>
											<option value="<?php echo $row->kelas; ?>" selected><?php echo $row->kelas; ?></option>
										<?php } else { ?>
											<option value="<?php echo $klas->nama_kelas; ?>"><?php echo $klas->nama_kelas; ?></option>
									<?php }
									} ?>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="retribusi">Retribusi</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="retribusi" name="retribusi" value="<?php echo $row->mretribusi; ?>">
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