<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?= strtoupper($headertitle);?></h3>
		<div class="ms-sm-auto my-sm-auto">
			<a href="#" data-bs-toggle="modal" data-bs-target="#tambah-tarif">
			<button type="button" class="btn btn-primary">
				<i class="ph-file-plus me-2"></i>
				Tambah
			</button>
			</a>
		</div>
	</div>
	
	<div class="card-body">
		<div class="table-responsive">
			<table class="table datatable-master4 table-striped table-hover">
				<thead>
					<tr>
						<th class="text-center">No</th>
						<th class="text-center">Jenis Retribusi</th>
						<th class="text-center">Satuan</th>
						<th class="text-center">Tarif Retribusi</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_tarifretribusi as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->jenis;?></td>
						<td><?= $row->satuan;?></td>
						<td><?= number_to_currency($row->mtarif_retribusi, 'IDR', 'id_ID', 0);?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="#" data-bs-toggle="modal" data-bs-target="#edit-tarif-<?= $row->id_tarif; ?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit">
									<i class="ph-pen"></i>
								</a>
								<a href="<?= site_url('master/hapustarifretribusi/'.$row->id_tarif); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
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

<div id="tambah-tarif" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Tambah <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/tambahtarifretribusi'); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">		
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Jenis Retribusi</label>
						<div class="col-sm-9">
							<input type="text" id="jenis" name="jenis" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Satuan</label>
						<div class="col-sm-9">
							<input type="text" id="satuan" name="satuan" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Tarif Retribusi</label>
						<div class="col-sm-9">
							<input type="number" id="tarif" name="tarif" class="form-control" required>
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

<?php foreach($dt_tarifretribusi as $row){ ?>
<div id="edit-tarif-<?= $row->id_tarif;?>" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Edit <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/edittarifretribusi/'.$row->id_tarif); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">		
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Jenis Retribusi</label>
						<div class="col-sm-9">
							<input type="text" id="jenis" name="jenis" value="<?= $row->jenis;?>" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Satuan</label>
						<div class="col-sm-9">
							<input type="text" id="satuan" name="satuan" value="<?= $row->satuan;?>" class="form-control" required>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Tarif Retribusi</label>
						<div class="col-sm-9">
							<input type="number" id="tarif" name="tarif" value="<?= $row->mtarif_retribusi;?>" class="form-control" required>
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