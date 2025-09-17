<?php foreach ($dt_setting as $row) { ?>

<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?= $headertitle; ?></h5>
	</div>

	<div class="card-body border-top">
		<form action="<?= site_url('setting/update/' . $row->idx); ?>" method="post">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Kabupaten</label>
				<div class="col-lg-4">
					<select id="kabupaten" name="kabupaten" class="form-control form-control-select2" data-placeholder="Pilih kabupaten..." required>
						<option></option>
						<?php foreach ($dt_kabupaten as $kab) {
							if ($row->id_kabupaten == $kab->id_kabupaten) { ?>
								<option value="<?= $row->id_kabupaten; ?>" selected><?= $kab->nama_kabupaten; ?></option>
							<?php } else { ?>
								<option value="<?= $kab->id_kabupaten; ?>"><?= $kab->nama_kabupaten; ?></option>
						<?php }} ?>
					</select>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Kode Kabupaten</label>
				<div class="col-lg-4">
					<input type="text" id="kode_wilayah" name="kode_wilayah" value="<?= $row->kode_wilayah; ?>" class="form-control" placeholder="Kode Wilayah" required>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Kode OPD</label>
				<div class="col-lg-4">
					<input type="text" id="kode_opd" name="kode_opd" value="<?= $row->kode_opd; ?>" class="form-control" placeholder="Kode OPD" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Nama OPD</label>
				<div class="col-lg-4">
					<input type="text" id="nama_opd" name="nama_opd" value="<?= $row->nama_opd; ?>" class="form-control" placeholder="Nama OPD" required>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Cronjob Key</label>
				<div class="col-lg-4">
					<input type="text" id="cronjobkey" name="cronjobkey" value="<?php echo $row->cronjobkey;?>" class="form-control" placeholder="Cronjob Key" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Cronjob Key Encrypted</label>
				<div class="col-lg-4">
					<textarea class="form-control" readonly><?php echo $row->cronjobkeyencrypted;?></textarea>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Notifikasi WhatsApp</label>
				<div class="col-lg-4">
					<select id="notifikasi" name="notifikasi" class="form-control form-control-select2" data-placeholder="Pilih status notifikasi..." required>
						<option></option>
						<?php if($row->notifikasi==0){ ?>
						<option value="0" selected>Tidak Aktif</option>
						<option value="1">Aktif</option>
						<?php } else if($row->notifikasi==1){ ?>
						<option value="0">Tidak Aktif</option>
						<option value="1" selected>Aktif</option>
						<?php } else { ?>
						<option value="0">Tidak Aktif</option>
						<option value="1">Aktif</option>
						<?php } ?>
					</select>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">MerchantPan</label>
				<div class="col-lg-4">
					<input type="text" id="merchantPan" name="merchantPan" value="<?php echo $row->merchantPan;?>" class="form-control" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Merchanthashkey</label>
				<div class="col-lg-4">
					<input type="text" id="merchanthashkey" name="merchanthashkey" value="<?php echo $row->merchanthashkey;?>" class="form-control" required>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">TerminalUser</label>
				<div class="col-lg-4">
					<input type="text" id="terminalUser" name="terminalUser" value="<?php echo $row->terminalUser;?>" class="form-control" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Storelabel</label>
				<div class="col-lg-4">
					<input type="text" id="storelabel" name="storelabel" value="<?php echo $row->storelabel;?>" class="form-control" required>
				</div>
			</div>

			<div class="text-end">
				<button type="submit" class="btn btn-primary" onclick="return confirm('Anda yakin data sudah benar?')">Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
			</div>
		</form>
	</div>
</div>

<?php } ?>