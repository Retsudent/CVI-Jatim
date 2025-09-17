<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?php echo strtoupper($headertitle);?></h3>
		<div class="ms-sm-auto my-sm-auto">
			<a href="#" data-bs-toggle="modal" data-bs-target="#tambah-waserver">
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
						<th class="text-center">Server WhatsApp</th>
						<th class="text-center">No WhatsApp</th>
						<th class="text-center">Api WhatsApp</th>
						<th class="text-center">Status</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_waserver as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->server_wa;?></td>
						<td><?= $row->no_wa;?></td>
						<td><?= $row->api_wa;?></td>
						<td><?php if ($row->aktif == "1") {; ?><span class="badge bg-primary">Aktif</span><?php } else { ?><span class="badge bg-danger">NonAktif</span><?php } ?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="<?= $row->server_wa; ?>/api/device/info?token=<?= $row->api_wa; ?>" target="_blank" class="text-body" data-bs-popup="tooltip" title="Lihat">
									<i class="ph-eye"></i>
								</a>
								
								<a href="#" data-bs-toggle="modal" data-bs-target="#edit-waserver-<?= $row->id_server; ?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit">
									<i class="ph-pen"></i>
								</a>
								<a href="<?= site_url('master/hapuswaserver/'.$row->id_server); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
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

<div id="tambah-waserver" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Tambah <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/tambahwaserver'); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">						
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Server WhatsApp</label>
						<div class="col-sm-9">
							<input type="text" id="server_wa" name="server_wa" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">No WhatsApp</label>
						<div class="col-sm-9">
							<input type="text" id="no_wa" name="no_wa" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">API WhatsApp</label>
						<div class="col-sm-9">
							<input type="text" id="api_wa" name="api_wa" class="form-control" required>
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

<?php foreach($dt_waserver as $row){ ?>
<div id="edit-waserver-<?= $row->id_server; ?>" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Edit <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/editwaserver/' . $row->id_server); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">						
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Server WhatsApp</label>
						<div class="col-sm-9">
							<input type="text" id="server_wa" name="server_wa" value="<?= $row->server_wa;?>" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">No WhatsApp</label>
						<div class="col-sm-9">
							<input type="text" id="no_wa" name="no_wa" value="<?= $row->no_wa;?>" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">API WhatsApp</label>
						<div class="col-sm-9">
							<input type="text" id="api_wa" name="api_wa" value="<?= $row->api_wa;?>" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Status WhatsApp</label>
						<div class="col-sm-9">
							<select class="form-control form-control-select2" id="status" name="status" data-placeholder="Pilih status" required>
								<option></option>
								<option value="<?php echo $row->aktif; ?>" selected><?php if ($row->aktif == "1") {
																						echo "Aktif";
																					} else {
																						echo "NonAktif";
																					} ?></option>
								<option value="1">Aktif</option>
								<option value="0">NonAktif</option>
							</select>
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