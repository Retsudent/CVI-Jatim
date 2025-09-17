<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA OPERATOR</h3>
			<div class="header-elements">
				<a href="<?php echo site_url('master/tambahoperator'); ?>">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Operator</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-operator table-bordered">
					<thead>
						<tr>
							<th class="text-center"></th>
							<th class="text-center">Nama</th>
							<th>Alamat</th>
							<th>Telepon</th>
							<th>Username</th>
							<th>Akses</th>
							<th class="text-center">Opsi</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_operator as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->nama; ?></td>
								<td><?php echo $row->alamat; ?></td>
								<td><?php echo $row->telp; ?></td>
								<td><?php echo $row->username; ?></td>
								<td><?php echo $row->nama_akses; ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="<?php echo site_url('master/editoperator/' . $row->id_user); ?>" class="list-icons-item text-primary-600" title="Edit operator"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapusoperator/' . $row->id_user); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus operator?')" title="Hapus operator"><i class="icon-trash"></i></a>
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

<div id="tambah-operator" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahoperator'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Operator</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<legend class="text-uppercase font-size-sm font-weight-bold">Data Operator</legend>
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="nama">Nama</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="nama" name="nama">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="alamat">Alamat</label>
						<div class="col-lg-8">
							<textarea class="form-control" rows="2" id="alamat" name="alamat" /></textarea>
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="telp">Telepon</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="telp" name="telp">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="username">Username</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="username" name="username">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="password">Password</label>
						<div class="col-lg-8">
							<input type="password" class="form-control" id="password" name="password">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="akses">Hak Akses</label>
						<div class="col-lg-8">
							<select class="form-control select-search" id="hak_akses" name="hak_akses" data-placeholder="Pilih hak akses" required>
								<option></option>
								<?php foreach ($dt_akses as $row) { ?>
									<option value="<?php echo $row->id_akses; ?>"><?php echo $row->nama_akses; ?></option>
								<?php } ?>
							</select>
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

<?php foreach ($dt_operator as $row) { ?>
	<div id="edit-operator-<?php echo $row->id_user; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editoperator/' . $row->id_user); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit Operator</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<legend class="text-uppercase font-size-sm font-weight-bold">Data Operator</legend>
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="nama">Nama</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="nama" name="nama" value="<?php echo $row->nama; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="alamat">Alamat</label>
							<div class="col-lg-8">
								<textarea class="form-control" rows="2" id="alamat" name="alamat" /><?php echo $row->alamat; ?></textarea>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="telp">Telepon</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="telp" name="telp" value="<?php echo $row->telp; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="username">Username</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="username" name="username" value="<?php echo $row->username; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="password">Password</label>
							<div class="col-lg-8">
								<input type="password" class="form-control" id="password" name="password" placeholder="Masukan password anda" required>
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