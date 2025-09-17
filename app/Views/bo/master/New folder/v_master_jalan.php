<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA JALAN</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-jalan">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Jalan</button>
				</a>
			</div>
		</div>
		
		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-jalan table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">NO RUAS</th>
							<th class="text-center">NAMA RUAS</th>
							<th class="text-center">STATUS JALAN</th>
							<th class="text-center">KECAMATAN</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php 
							$no=1;
							foreach($dt_jalan as $row){
						?>
						<tr>
							<td class="text-center"><?php echo $no++;?></td>
							<td class="font-w600"><?php echo $row->no_ruas;?></td>
							<td class="font-w600"><?php echo $row->nama_jalan;?></td>
							<td class="font-w600"><?php echo $row->status_jalan;?></td>
							<td class="font-w600"><?php echo $row->nama_kecamatan;?></td>
							<td class="text-center">
								<div class="list-icons">
									<a href="#" data-toggle="modal" data-target="#edit-jalan-<?php echo $row->id_jalan;?>" class="list-icons-item text-primary-600" title="Edit jalan"><i class="icon-pencil7"></i></a>
									<a href="<?php echo site_url('master/hapusjalan/'.$row->id_jalan);?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus jalan?')" title="Hapus jalan"><i class="icon-trash"></i></a>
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

<div id="tambah-jalan" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
		<form action="<?php echo site_url('master/tambahjalan');?>" method="post">
			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
			<div class="modal-header bg-info">
				<h6 class="modal-title">Tambah Jalan</h6>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>

			<div class="modal-body">
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="no_ruas">Nomor Ruas</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" id="no_ruas" name="no_ruas">
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="jalan">Nama jalan</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" id="jalan" name="jalan">
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="status">Status Jalan</label>
					<div class="col-lg-8">
						<select class="select-search form-control" name="status" data-placeholder="Pilih status jalan">
							<option></option>
							<option value="NASIONAL">NASIONAL</option>
							<option value="PROVINSI">PROVINSI</option>
							<option value="KABUPATEN">KABUPATEN</option>
						</select>
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="kecamatan">Kecamatan</label>
					<div class="col-lg-8">
						<select class="form-control select-search" id="kecamatan" name="kecamatan" data-placeholder="Pilih kecamatan" required>
							<option></option>
							<?php foreach($dt_kecamatan as $row){?>
							<option value="<?php echo $row->id_kecamatan;?>"><?php echo $row->nama_kecamatan;?></option>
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

<?php foreach($dt_jalan as $row){ ?>
<div id="edit-jalan-<?php echo $row->id_jalan;?>" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
		<form action="<?php echo site_url('master/editjalan/'.$row->id_jalan);?>" method="post">
			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
			<div class="modal-header bg-info">
				<h6 class="modal-title">Edit jalan</h6>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
	
			<div class="modal-body">
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="no_ruas">Nomor Ruas</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" id="no_ruas" name="no_ruas" value="<?php echo $row->no_ruas;?>">
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="jalan">Nama jalan</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" id="jalan" name="jalan" value="<?php echo $row->nama_jalan;?>">
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="status">Status Jalan</label>
					<div class="col-lg-8">
						<select class="select-search form-control" name="status" data-placeholder="Pilih status jalan">
							<option value="<?php echo $row->status_jalan;?>" selected><?php echo $row->status_jalan;?></option>
							<option></option>
							<option value="NASIONAL">NASIONAL</option>
							<option value="PROVINSI">PROVINSI</option>
							<option value="KABUPATEN">KABUPATEN</option>
						</select>
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="kecamatan">Kecamatan</label>
					<div class="col-lg-8">
						<select class="form-control select-search" id="kecamatan" name="kecamatan" data-placeholder="Pilih kecamatan" required>
							<option value="<?php echo $row->id_kecamatan;?>" selected><?php echo $row->nama_kecamatan;?></option>
							<option></option>
							<?php foreach($dt_kecamatan as $kec){?>
							<option value="<?php echo $kec->id_kecamatan;?>"><?php echo $kec->nama_kecamatan;?></option>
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
<?php } ?>