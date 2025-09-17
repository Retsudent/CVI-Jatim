<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA AKUN PETUGAS / KOORDINATOR</h3>
		</div>
		
		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-petugas table-bordered">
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
							$no=1;
							foreach($dt_petugas as $row){
						?>
						<tr>
							<td class="text-center"><?php echo $no++;?></td>
							<td class="font-w600"><?php echo $row->nama;?></td>
							<th class="d-none d-sm-table-cell"><?php echo $row->alamat;?></th>
							<th class="d-none d-sm-table-cell"><?php echo $row->telp;?></th>
							<th class="d-none d-sm-table-cell"><?php echo $row->username;?></th>
							<td class="text-center">
								<div class="list-icons">
									<a href="#" data-toggle="modal" data-target="#edit-petugas-<?php echo $row->id_user;?>" class="list-icons-item text-primary-600" title="Edit petugas"><i class="icon-pencil7"></i></a>
									<a href="<?php echo site_url('master/hapuspetugas/'.$row->id_user);?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus petugas?')" title="Hapus petugas"><i class="icon-trash"></i></a>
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

<?php foreach($dt_petugas as $row){ ?>
<div id="edit-petugas-<?php echo $row->id_user;?>" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
		<form action="<?php echo site_url('master/editpetugas/'.$row->id_user);?>" method="post">
			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
			<div class="modal-header bg-info">
				<h6 class="modal-title">Edit Petugas / Koordinator</h6>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>

			<div class="modal-body">
				<legend class="text-uppercase font-size-sm font-weight-bold">Data petugas</legend>
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="nama">Nama</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" id="nama" name="nama" value="<?php echo $row->nama;?>">
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="alamat">Alamat</label>
					<div class="col-lg-8">
						<textarea class="form-control" rows="2" id="alamat" name="alamat"/><?php echo $row->alamat;?></textarea>
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="telp">Telepon</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" id="telp" name="telp" value="<?php echo $row->telp;?>">
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="username">Username</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" id="username" name="username" value="<?php echo $row->username;?>">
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