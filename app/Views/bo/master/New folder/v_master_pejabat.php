<div class="content">
	<div class="card">
		<div class="card-header bg-white header-elements-sm-inline">
			<h3 class="card-title">DATA PEJABAT</h3>
			<div class="header-elements">
				<a href="#" data-toggle="modal" data-target="#tambah-pejabat">
					<button type="button" class="btn btn-info"><i class="icon-file-plus mr-2"></i> Tambah Pejabat</button>
				</a>
			</div>
		</div>

		<div class="card-body">
			<div class="table-responsive">
				<table class="table datatable-pejabat table-bordered">
					<thead>
						<tr>
							<th class="text-center">NO</th>
							<th class="text-center">NIP</th>
							<th class="text-center">NAMA</th>
							<th class="text-center">PANGKAT</th>
							<th class="text-center">JABATAN</th>
							<th class="text-center">TTD</th>
							<th class="text-center">STATUS</th>
							<th class="text-center">OPSI</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($dt_pejabat as $row) {
						?>
							<tr>
								<td class="text-center"><?php echo $no++; ?></td>
								<td class="font-w600"><?php echo $row->nip; ?></td>
								<td class="font-w600"><?php echo $row->nama_pejabat; ?></td>
								<td class="font-w600"><?php echo $row->pangkat; ?></td>
								<td class="font-w600"><?php echo $row->jabatan; ?></td>
								<td class="text-center">
									<?php if ($row->ttd != '') { ?>
										<img class="card-img img-fluid" src="<?php echo site_url('master/filettd/' . $row->ttd); ?>" alt="">
										<hr />
									<?php } else { ?>
										<img class="card-img img-fluid" src="<?php echo base_url('assets/images/image-not-found.png'); ?>" alt="">
									<?php } ?>
								</td>
								<td class="d-sm-table-cell"><?php if ($row->aktif == "1") {; ?><span class="badge badge-primary">Aktif</span><?php } else { ?><span class="badge badge-danger">NonAktif</span><?php } ?></td>
								<td class="text-center">
									<div class="list-icons">
										<a href="#" data-toggle="modal" data-target="#edit-pejabat-<?php echo $row->id_pejabat; ?>" class="list-icons-item text-primary-600" title="Edit pejabat"><i class="icon-pencil7"></i></a>
										<a href="<?php echo site_url('master/hapuspejabat/' . $row->id_pejabat); ?>" class="list-icons-item text-danger-600" onclick="return confirm('Anda yakin akan menghapus data pejabat?')" title="Hapus pejabat"><i class="icon-trash"></i></a>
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

<div id="tambah-pejabat" class="modal fade">
	<div class="modal-dialog">
		<div class="modal-content">
			<form action="<?php echo site_url('master/tambahpejabat'); ?>" method="post">
				<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
				<div class="modal-header bg-primary">
					<h6 class="modal-title">Tambah <?= $headertitle;?></h6>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="nip">NIP</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="nip" name="nip">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="nama_pejabat">Nama Pejabat</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="nama_pejabat" name="nama_pejabat">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="pangkat">Pangkat</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" id="pangkat" name="pangkat">
						</div>
					</div>

					<div class="form-group row">
						<label class="col-lg-4 col-form-label" for="jabatan">Jabatan</label>
						<div class="col-lg-8">
							<select class="form-control select-search" id="jabatan" name="jabatan" data-placeholder="Pilih jabatan" required>
								<option></option>
								<option value="kadis">Kadis</option>
								<option value="kabid">Kabid</option>
								<option value="kasie">Kasie</option>
								<option value="kauptd">Kauptd</option>
								<option value="bendahara">Bendahara</option>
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

<?php foreach ($dt_pejabat as $row) { ?>
	<div id="edit-pejabat-<?php echo $row->id_pejabat; ?>" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="<?php echo site_url('master/editpejabat/' . $row->id_pejabat); ?>" method="post" enctype="multipart/form-data">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="modal-header bg-primary">
						<h6 class="modal-title">Edit <?= $headertitle;?></h6>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body">
						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="nip">NIP</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="nip" name="nip" value="<?php echo $row->nip; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="nama_pejabat">Nama Pejabat</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="nama_pejabat" name="nama_pejabat" value="<?php echo $row->nama_pejabat; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="pangkat">Pangkat</label>
							<div class="col-lg-8">
								<input type="text" class="form-control" id="pangkat" name="pangkat" value="<?php echo $row->pangkat; ?>">
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="jabatan">Jabatan</label>
							<div class="col-lg-8">
								<select class="form-control select-search" id="jabatan" name="jabatan" data-placeholder="Pilih jabatan" required>
									<option value="<?php echo $row->jabatan; ?>"><?php echo $row->jabatan; ?></option>
									<option></option>
									<option value="kadis">Kadis</option>
									<option value="kabid">Kabid</option>
									<option value="kasie">Kasie</option>
									<option value="kauptd">Kauptd</option>
									<option value="bendahara">Bendahara</option>
								</select>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="ttd">TTD</label>
							<div class="col-lg-8">
								<?php if ($row->ttd != '') { ?>
									<img class="card-img img-fluid w-75" src="<?php echo site_url('master/filettd/' . $row->ttd); ?>" alt="">
									<hr />
								<?php } else { ?>
									<img class="card-img img-fluid w-75" src="<?php echo base_url('assets/bo/images/image-not-found.png'); ?>" alt="">
								<?php } ?>
								<input type="file" id="file_ttd" name="file_ttd" accept="image/*" class="form-input-styled" data-fouc>
							</div>
						</div>

						<div class="form-group row">
							<label class="col-lg-4 col-form-label" for="status">Status</label>
							<div class="col-lg-8">
								<select class="form-control select-search" id="status" name="status" data-placeholder="Pilih status" required>
									<option value="<?php echo $row->aktif; ?>" selected><?php if ($row->aktif == "1") {
																							echo "Aktif";
																						} else {
																							echo "Tidak Aktif";
																						} ?></option>
									<option value="1">Aktif</option>
									<option value="0">Tidak Aktif</option>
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