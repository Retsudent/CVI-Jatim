<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?php echo $headertitle; ?></h5>
	</div>

	<?php foreach($dt_petugas as $row){ ?>
	<div class="card-body border-top">
		<form action="<?= site_url('pasar/proseseditpetugas/'.$row->id_user); ?>" method="post">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			<input type="hidden" name="idx" value="<?= $row->id_user; ?>">
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Pasar</label>
				<div class="col-lg-4">
					<select name="pasar" id="pasar" class="form-control form-control-select2" data-placeholder="Pilih pasar..." required>
						<option></option>
						<?php foreach ($dt_pasar as $psr) {
						if ($row->id_pasar == $psr->id_pasar) { ?>
						<option value="<?= $row->id_pasar; ?>" selected><?= $psr->nama_pasar; ?></option>
						<?php } else { ?>
						<option value="<?= $psr->id_pasar; ?>"><?= $psr->nama_pasar; ?></option>
						<?php }} ?>
					</select>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Hak Akses</label>
				<div class="col-lg-4">
					<select id="akses" name="akses" class="form-control form-control-select2" data-placeholder="Pilih hak akses..." required>
						<option></option>
						<?php foreach ($dt_akses as $aks) { 
							if($row->akses==$aks->id_akses){ ?>
							<option value="<?= $row->akses; ?>" selected><?= $aks->nama_akses; ?></option>
						<?php } else { ?>
							<option value="<?= $aks->id_akses; ?>"><?= $aks->nama_akses; ?></option>
						<?php }} ?>
					</select>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Nama</label>
				<div class="col-lg-4">
					<input type="text" name="nama" id="nama" value="<?= $row->nama_koor;?>" class="form-control" placeholder="Nama" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">NIP</label>
				<div class="col-lg-4">
					<input type="text" name="nip" id="nip" value="<?= $row->nip_koor;?>" class="form-control" placeholder="NIP">
				</div>
			</div>
			
			<div id="cek_telp"></div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Alamat</label>
				<div class="col-lg-4">
					<textarea name="alamat" id="alamat" class="form-control" placeholder="Alamat"><?= $row->alamat_koor;?></textarea>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Telepon / WA</label>
				<div class="col-lg-4">
					<input type="tel" name="telp" id="telp" value="<?= $row->telp_koor;?>" class="form-control" placeholder="Nomor telepon / whatsapp" required>
					<input type="hidden" id="telp_cek" name="telp_cek">
				</div>
			</div>

			<div class="text-end">
				<button type="submit" id="simpan" class="btn btn-primary" onclick="return confirm('Anda yakin data sudah benar?')">Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
			</div>
		</form>
	</div>
	<?php } ?>
</div>

<script type="text/javascript">
	jQuery(function($) {
		$("#telp").keyup(function() {
			if ($("#telp").val().length > 9) {
				var telp = $("#telp").val();
				$.ajax({
					url: "<?php echo base_url('cronjob/cekwhatsapp'); ?>",
					type: 'GET',
					data: {
						'id': telp,
					},
					success: function(response) {
						var json = JSON.parse(response);
						if (json.data[0].status == "online") {
							$("#cek_telp").html("<div class='alert alert-success border-0 alert-dismissible fade show'>Nomor Whatsapp AKTIF.</div>");
							$("#telp_cek").val("1");
						} else if (json.data[0].status == "offline") {
							$("#cek_telp").html("<div class='alert alert-danger border-0 alert-dismissible fade show'>Nomor Whatsapp TIDAK AKTIF, harap gunakan nomor yang AKTIF.</div>");
							$("#telp_cek").val("0");
						} else {
							$("#cek_telp").html("");

						}
					}
				});
			};
		});
	});
</script>