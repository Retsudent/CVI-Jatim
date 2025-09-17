<div class="card">		
	<div class="card-header d-sm-flex align-items-sm-center py-sm-0">
		<h3 class="py-sm-3 mb-sm-auto"><?= strtoupper($headertitle);?></h3>
		<div class="ms-sm-auto my-sm-auto">
			<a href="#" data-bs-toggle="modal" data-bs-target="#tambah-kecamatan">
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
						<th class="text-center">ID Kecamatan</th>
						<th class="text-center">Nama Kabupaten</th>
						<th class="text-center">Nama Kecamatan</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$no=1;
						foreach($dt_kecamatan as $row){
					?>
					<tr>
						<td class="text-center"><?= $no++;?></td>
						<td><?= $row->id_kecamatan;?></td>
						<td><?= $row->nama_kabupaten;?></td>
						<td><?= $row->nama_kecamatan;?></td>
						<td class="text-center">
							<div class="d-inline-flex">
								<a href="#" data-bs-toggle="modal" data-bs-target="#edit-kecamatan-<?= $row->id_kecamatan; ?>" class="text-body mx-1" data-bs-popup="tooltip" title="Edit">
									<i class="ph-pen"></i>
								</a>
								<a href="<?= site_url('master/hapuskecamatan/'.$row->id_kecamatan); ?>" class="text-body" data-bs-popup="tooltip" title="Hapus" onclick="return confirm('Anda yakin akan menghapus data?')">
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

<div id="tambah-kecamatan" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Tambah <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/tambahkecamatan'); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">		
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Nama Kabupaten</label>
						<div class="col-sm-9">
							<select class="form-control form-control-select2" name="kabupaten" data-placeholder="Pilih kabupaten" required>
								<option></option>
								<?php foreach ($dt_kabupaten as $row) { ?>
									<option value="<?php echo $row->id_kabupaten; ?>"><?php echo $row->nama_kabupaten; ?></option>
								<?php } ?>
							</select>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Nama Kecamatan</label>
						<div class="col-sm-9">
							<input type="text" id="kecamatan" name="kecamatan" class="form-control" required>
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

<?php foreach($dt_kecamatan as $row){ ?>
<div id="edit-kecamatan-<?= $row->id_kecamatan; ?>" class="modal fade" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="ph-file-plus me-2"></i>
					Edit <?= $headertitle;?>
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			
			<form action="<?= site_url('master/editkecamatan/' . $row->id_kecamatan); ?>" class="form-horizontal" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-body">
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Nama Kabupaten</label>
						<div class="col-sm-9">
							<select class="form-control form-control-select2" name="kabupaten" data-placeholder="Pilih kabupaten" required>
								<option></option>
								<?php foreach ($dt_kabupaten as $prov) {
									if ($prov->id_kabupaten == $row->id_kabupaten) { ?>
										<option value="<?php echo $row->id_kabupaten; ?>" selected><?php echo $row->nama_kabupaten; ?></option>
									<?php } else { ?>
										<option value="<?php echo $prov->id_kabupaten; ?>"><?php echo $prov->nama_kabupaten; ?></option>
								<?php }
								} ?>
							</select>
						</div>
					</div>
					
					<div class="row mb-3">
						<label class="col-form-label col-sm-3 text-lg-end">Nama Kecamatan</label>
						<div class="col-sm-9">
							<input type="text" id="kecamatan" name="kecamatan" value="<?= $row->nama_kecamatan;?>" class="form-control" required>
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