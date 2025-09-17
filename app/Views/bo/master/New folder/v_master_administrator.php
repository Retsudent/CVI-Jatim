<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA ADMINISTRATOR</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-admin">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Administrator</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-admin table-bordered">
					<thead>
						<tr>
							<th class="text-center"></th>
							<th class="text-center">Nama</th>
							<th class="d-none d-sm-table-cell">Alamat</th>
							<th class="d-none d-sm-table-cell">Telepon</th>
							<th class="d-none d-sm-table-cell">Username</th>
							<th class="text-center">Opsi</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_admin as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->nama; ?></td>
								<th class="d-none d-sm-table-cell"><?php echo $row->alamat; ?></th>
								<th class="d-none d-sm-table-cell"><?php echo $row->telp; ?></th>
								<th class="d-none d-sm-table-cell"><?php echo $row->username; ?></th>
								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-admin-<?php echo $row->id_user; ?>" class="list-icons-item text-primary-600" title="Edit admin"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapusadmin/' . $row->id_user); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus admin?')" title="Hapus admin"><i class="icon-trash"></i></a>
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

<div id="tambah-admin" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahadmin'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-info">
					<h6 class="modal-title">Tambah Admin</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<legend class="text-uppercase font-size-sm font-weight-bold">Data Administrator</legend>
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
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-link" data-dismiss="modal">Tutup</button>
					<button type="submit" class="btn bg-info">Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<?php foreach ($dt_admin as $row) { ?>
	<div id="edit-admin-<?php echo $row->id_user; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editadmin/' . $row->id_user); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-info">
						<h6 class="modal-title">Edit Admin</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<legend class="text-uppercase font-size-sm font-weight-bold">Data Administrator</legend>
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

<script type="text/javascript">
	jQuery(function($) {
		$('#password').password({
			enterPass: 'Masukan kata sandi',
			shortPass: 'Kata sandi terlalu lemah',
			containsField: 'Kata sandi tidak boleh mengandung username',
			steps: {
				// Easily change the steps' expected score here
				13: 'Kata sandi tidak aman',
				33: 'Kata sandi lemah, tambahkan kombinasi huruf & angka',
				82: 'Kata sandi sedang, tambahkan karakter khusus',
				98: 'Kata sandi kuat',
			},
			showPercent: false,
			showText: true, // shows the text tips
			animate: true, // whether or not to animate the progress bar on input blur/focus
			animateSpeed: 'fast', // the above animation speed
			field: '#username', // select the match field (selector or jQuery instance) for better password checks
		}).on('password.score', function (e, score) {
			if (score > 98) {
				$("#simpan").prop('disabled', false);
            } else {
				$("#simpan").prop('disabled', true);
            }
		});
	});
</script>