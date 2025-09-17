<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?php echo strtoupper($headertitle);?></h3>
		<div class="ms-sm-auto my-sm-auto">
			<a href="#" data-bs-toggle="modal" data-bs-target="#tambah-fasilitas">
			<button type="button" class="btn btn-primary">
				<i class="ph-file-plus me-2"></i>
				Tambah
			</button>
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-master3 table-striped table-hover">
				<thead>
					<tr>
						<th class="text-center">No</th>
						<th class="text-center">Fasilitas</th>
						<th class="text-center">Icon</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_fasilitas as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->nama_fasilitas;?></td>
						<td><i class="<?= $row->icon;?>"></i> <?= $row->icon;?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="#" data-bs-toggle="modal" data-bs-target="#edit-fasilitas-<?= $row->id_fasilitas; ?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit">
									<i class="ph-pen"></i>
								</a>
								<a href="<?= site_url('master/hapusfasilitas/'.$row->id_fasilitas); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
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

<div id="tambah-fasilitas" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Tambah <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/tambahfasilitas'); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">						
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Fasilitas</label>
						<div class="col-sm-9">
							<input type="text" id="nama_fasilitas" name="nama_fasilitas" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Icon</label>
						<div class="col-sm-9">
							<input type="text" id="icon" name="icon" class="form-control" required>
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

<?php foreach($dt_fasilitas as $row){ ?>
<div id="edit-fasilitas-<?= $row->id_fasilitas; ?>" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Edit <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/editfasilitas/' . $row->id_fasilitas); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">						
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Fasilitas</label>
						<div class="col-sm-9">
							<input type="text" id="nama_fasilitas" name="nama_fasilitas" value="<?= $row->nama_fasilitas;?>" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Icon</label>
						<div class="col-sm-9">
							<input type="text" id="icon" name="icon" value="<?= $row->icon;?>" class="form-control" required>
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