<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?= strtoupper($headertitle);?></h3>
		<div class="ms-sm-auto my-sm-auto">
			<a href="#" data-bs-toggle="modal" data-bs-target="#tambah-target">
			<button type="button" class="btn btn-primary">
				<i class="ph-file-plus me-2"></i>
				Tambah
			</button>
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-master6 table-striped table-hover">
				<thead>
					<tr>
						<th class="text-center">No</th>
						<th class="text-center">Nama Pasar</th>
						<th class="text-center">Kode Rekening</th>
						<th class="text-center">Nama Rekening</th>
						<th class="text-center">Tahun Target</th>
						<th class="text-center">Target Retribusi</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_targetretribusi as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->nama_pasar;?></td>
						<td><?= $row->nama_rekening;?></td>
						<td><?= $row->kode_rekening;?></td>
						<td><?= $row->tahun_target;?></td>
						<td><?php if($row->target_retribusi != 0){ echo number_to_currency($row->target_retribusi, 'IDR', 'id_ID', 0); }?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="#" data-bs-toggle="modal" data-bs-target="#edit-target-<?= $row->id_target; ?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit">
									<i class="ph-pen"></i>
								</a>
								<a href="<?= site_url('master/hapustargetretribusi/'.$row->id_target); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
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

<div id="tambah-target" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Tambah <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/tambahtargetretribusi'); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">		
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Pasar</label>
						<div class="col-sm-9">
							<select id="pasar" name="pasar" class="form-control form-control-select2" data-placeholder="Pilih pasar..." required>
								<option></option>
								<?php foreach ($dt_pasar as $row) { ?>
									<option value="<?= $row->id_pasar; ?>"><?= $row->nama_pasar; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Kode Rekening</label>
						<div class="col-sm-9">
							<input type="text" id="kode_rekening" name="kode_rekening" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Nama Rekening</label>
						<div class="col-sm-9">
							<textarea rows="3" cols="3" name="nama_rekening" id="nama_rekening" class="form-control"></textarea>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Tahun Target</label>
						<div class="col-sm-9">
							<input type="number" id="tahun_target" name="tahun_target" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Target Retribusi</label>
						<div class="col-sm-9">
							<input type="number" id="target_retribusi" name="target_retribusi" class="form-control" required>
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

<?php foreach($dt_targetretribusi as $row){ ?>
<div id="edit-target-<?= $row->id_target;?>" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Edit <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/edittargetretribusi/'.$row->id_target); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<input type="hidden" name="idx" value="<?= $row->id_target; ?>">
				<div class="modal-body">		
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Pasar</label>
						<div class="col-sm-9">
							<select id="pasar" name="pasar" class="form-control form-control-select2" data-placeholder="Pilih pasar..." required>
								<option></option>
								<?php foreach ($dt_pasar as $psr){
									if($row->id_pasar == $psr->id_pasar){ ?>
									<option value="<?= $row->id_pasar; ?>" selected><?= $psr->nama_pasar; ?></option>
									<?php } else { ?>
									<option value="<?= $psr->id_pasar; ?>"><?= $psr->nama_pasar; ?></option>
								<?php }} ?>
							</select>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Kode Rekening</label>
						<div class="col-sm-9">
							<input type="text" id="kode_rekening" name="kode_rekening" value="<?= $row->kode_rekening;?>" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Nama Rekening</label>
						<div class="col-sm-9">
							<textarea rows="3" cols="3" name="nama_rekening" id="nama_rekening" class="form-control"><?= $row->nama_rekening;?></textarea>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Tahun Target</label>
						<div class="col-sm-9">
							<input type="number" id="tahun_target" name="tahun_target" value="<?= $row->tahun_target;?>" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Target Retribusi</label>
						<div class="col-sm-9">
							<input type="number" id="target_retribusi" name="target_retribusi" value="<?= $row->target_retribusi;?>" class="form-control" required>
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