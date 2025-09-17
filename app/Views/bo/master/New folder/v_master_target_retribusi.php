<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA TARGET RETRIBUSI</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-target">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Target</button>
				</a>
			</div>
		</div>
		
		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-target table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">NAMA KECAMATAN</th>
							<th class="text-center">TARGET RETRIBUSI</th>
							<th class="text-center">TAHUN</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php 
							$no=1;
							foreach($dt_target as $row){
						?>
						<tr>
							<td class="text-center"><?php echo $no++;?></td>
							<td class="font-w600"><?php echo $row->nama_kecamatan;?></td>
							<td class="font-w600">Rp <?php echo number_format($row->target_retribusi, 0, ",", ".");?></td>
							<td class="font-w600"><?php echo $row->tahun;?></td>
							<td class="text-center">
								<div class="list-icons">
									<a href="#" data-toggle="modal" data-target="#edit-target-<?php echo $row->id_target;?>" class="list-icons-item text-primary-600" title="Edit target"><i class="icon-pencil7"></i></a>
									<a href="<?php echo site_url('master/hapustargetretribusi/'.$row->id_target);?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus target retribusi?')" title="Hapus Target"><i class="icon-trash"></i></a>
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

<div id="tambah-target" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
		<form action="<?php echo site_url('master/tambahtargetretribusi');?>" method="post">
			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
			<div class="modal-header bg-info">
				<h6 class="modal-title">Tambah Target</h6>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>

			<div class="modal-body">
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
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="target_retribusi">Target Retribusi</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" id="target_retribusi" name="target_retribusi">
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="tahun">Tahun</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" id="tahun" name="tahun">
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

<?php foreach($dt_target as $row){ ?>
<div id="edit-target-<?php echo $row->id_target;?>" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
		<form action="<?php echo site_url('master/edittargetretribusi/'.$row->id_target);?>" method="post">
			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
			<div class="modal-header bg-info">
				<h6 class="modal-title">Edit Target</h6>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
	
			<div class="modal-body">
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
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="target_retribusi">Target Retribusi</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" id="target_retribusi" name="target_retribusi" value="<?php echo $row->target_retribusi;?>">
					</div>
				</div>
				
				<div class="form-group row">
					<label class="col-lg-4 col-form-label" for="tahun">Tahun</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" id="tahun" name="tahun" value="<?php echo $row->tahun;?>">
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