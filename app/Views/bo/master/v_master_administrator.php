<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?= strtoupper($headertitle);?></h3>
		<div class="ms-sm-auto my-sm-auto">
			<a href="#" data-bs-toggle="modal" data-bs-target="#tambah-admin">
			<button type="button" class="btn btn-primary">
				<i class="ph-file-plus me-2"></i>
				Tambah
			</button>
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-master5 table-striped table-hover">
				<thead>
					<tr>
						<th class="text-center">No</th>
						<th class="text-center">Nama</th>
						<th class="text-center">Telp</th>
						<th class="text-center">Email</th>
						<th class="text-center">Username</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_admin as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->nama;?></td>
						<td><?= $row->telp;?></td>
						<td><?= $row->email;?></td>
						<td><?= $row->username;?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="#" data-bs-toggle="modal" data-bs-target="#edit-admin-<?= $row->id_user; ?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit">
									<i class="ph-pen"></i>
								</a>
								<a href="<?= site_url('master/hapusadmin/'.$row->id_user); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
									<i class="ph-trash"></i>
								</a>
							</div>
						</td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<div id="tambah-admin" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Tambah <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/tambahadmin'); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">		
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Nama</label>
						<div class="col-sm-9">
							<input type="text" id="nama" name="nama" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Telepon</label>
						<div class="col-sm-9">
							<input type="text" id="telp" name="telp" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Email</label>
						<div class="col-sm-9">
							<input type="email" id="email" name="email" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Username</label>
						<div class="col-sm-9">
							<input type="text" id="username" name="username" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Password</label>
						<div class="col-sm-9">
							<input type="password" id="password" name="pasworrd" class="form-control" required>
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-link" data-bs-dismiss="modal">Tutup</button>
					<button type="submit" class="btn btn-primary">Proses</button>
				</div>
			</form>
		</div>
	</div>
</div>

<?php foreach($dt_admin as $row){ ?>
<div id="edit-admin-<?= $row->id_user; ?>" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Edit <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/editadmin/' . $row->id_user); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">		
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Nama</label>
						<div class="col-sm-9">
							<input type="text" id="nama" name="nama" value="<?= $row->nama;?>" class="form-control" required>
						</div>
					</div>

					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Telepon</label>
						<div class="col-sm-9">
							<input type="text" id="telp" name="telp" value="<?= $row->telp;?>" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Email</label>
						<div class="col-sm-9">
							<input type="email" id="email" name="email" value="<?= $row->email;?>" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Username</label>
						<div class="col-sm-9">
							<input type="text" id="username" name="username" value="<?= $row->username;?>" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Password</label>
						<div class="col-sm-9">
							<input type="password" id="password" name="password" class="form-control" required>
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-link" data-bs-dismiss="modal">Tutup</button>
					<button type="submit" class="btn btn-primary">Proses</button>
				</div>
			</form>
		</div>
	</div>
</div>
<?php } ?>