<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA SERVER WHATSAPP</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-waserver">
					<button type="button" class="btn bg-primary"><i class="icon-file-plus mr-2"></i> Tambah Server WA</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-waserver table-bordered">
					<thead>
						<tr>
							<th class="text-center">No</th>
							<th class="text-center">Server WhatsApp</th>
							<th class="text-center">No WhatsApp</th>
							<th class="text-center">Api WhatsApp</th>
							<th class="text-center">Status</th>
							<th class="text-center">Opsi</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_waserver as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->server_wa; ?></td>
								<td class="font-w600"><?php echo $row->no_wa; ?></td>
								<td class="font-w600"><?php echo $row->api_wa; ?></td>
								<td class="font-w600"><?php if ($row->aktif == "1") {; ?><span class="badge badge-primary">Aktif</span><?php } else { ?><span class="badge badge-danger">NonAktif</span><?php } ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="<?php echo $row->server_wa; ?>/api/device/info?token=<?php echo $row->api_wa; ?>" target="_blank" class="list-icons-item text-info-600" title="Lihat Server"><i class="icon-search4"></i></a>
										<a href="#" data-toggle="modal" data-target="#edit-waserver-<?php echo $row->id_server; ?>" class="list-icons-item text-primary-600" title="Edit Server WhatsApp"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapuswaserver/' . $row->id_server); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus Server WhatsApp?')" title="Hapus Server WhatsApp"><i class="icon-trash"></i></a>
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

<div id="tambah-waserver" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahwaserver'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-primary">
					<h6 class="modal-title">Tambah Server WhatsApp</h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="server_wa">Server WhatsApp</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="server_wa" name="server_wa">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="no_wa">No WhatsApp</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="no_wa" name="no_wa">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="api_wa">API WhatsApp</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="api_wa" name="api_wa">
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-link" data-dismiss="modal">Tutup</button>
					<button type="submit" class="btn bg-primary">Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<?php foreach ($dt_waserver as $row) { ?>
	<div id="edit-waserver-<?php echo $row->id_server; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editwaserver/' . $row->id_server); ?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-primary">
						<h6 class="modal-title">Edit Server WhatsApp</h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="server_wa">Server WhatsApp</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="server_wa" name="server_wa" value="<?php echo $row->server_wa; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="no_wa">No WhatsApp</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="no_wa" name="no_wa" value="<?php echo $row->no_wa; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="api_wa">API WhatsApp</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="api_wa" name="api_wa" value="<?php echo $row->api_wa; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="status">Aktif</label>
							<div class="col-lg-8">
								<select class="form-control select-search" id="status" name="status" data-placeholder="Pilih status" required>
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
						<button type="button" class="btn btn-link" data-dismiss="modal">Tutup</button>
						<button type="submit" class="btn bg-primary">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php } ?>