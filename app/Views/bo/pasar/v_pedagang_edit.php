<?php if(!empty($dt_pedagang)){
foreach ($dt_pedagang as $row){ ?>

<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?php echo $headertitle; ?></h5>
	</div>

	<div class="card-body border-top">
		<form action="<?php echo site_url('pasar/proseseditpedagang/'.$row->id_pedagang); ?>" method="post">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			<input type="hidden" name="idx" value="<?= $row->id_pedagang;?>">
			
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
				
				<label class="col-lg-2 col-form-label text-lg-end">Jenis Lapak</label>
				<div class="col-lg-4">
					<select name="jenis_lapak" id="jenis_lapak" class="form-control form-control-select2" data-placeholder="Pilih jenis lapak..." required>
						<option></option>
						<option value="<?= $row->jenis_lapak; ?>" selected><?= $row->jenis_lapak; ?></option>
						<?php foreach($dt_jenislapak as $lpk){ ?>
						<option value="<?= $lpk->id_jenis_or;?>"><?= $lpk->jenis_or;?></option>
						<?php } ?>
					</select>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Nama Lapak</label>
				<div class="col-lg-4">
					<input type="text" name="nama_lapak" id="nama_lapak" value="<?= $row->nama_lapak;?>" class="form-control" placeholder="Nama Lapak" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Kode Lapak</label>
				<div class="col-lg-4">
					<input type="text" name="kode_lapak" id="kode_lapak" value="<?= $row->kode_lapak;?>" class="form-control" placeholder="Kode Lapak" required>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Jualan</label>
				<div class="col-lg-4">
					<input type="text" name="jualan" id="jualan" value="<?= $row->jualan;?>" class="form-control" placeholder="Jualan" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Dasaran</label>
				<div class="col-lg-4">
					<select name="dasaran" id="dasaran" class="form-control form-control-select2" data-placeholder="Pilih dasaran..." required>
						<option></option>
						<option value="<?= $row->dasaran; ?>" selected><?= $row->dasaran; ?></option>
						<option value="KIOS">KIOS</option>
						<option value="LOS">LOS</option>
					</select>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Nama Pedagang</label>
				<div class="col-lg-4">
					<input type="text" name="nama_pedagang" id="nama_pedagang" value="<?= $row->nama_pedagang;?>" class="form-control" placeholder="Nama pedagang" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Alamat Pedagang</label>
				<div class="col-lg-4">
					<textarea name="alamat_pedagang" id="alamat_pedagang" class="form-control" placeholder="Alamat pedagang"><?= $row->alamat_pedagang;?></textarea>
				</div>
			</div>
			
			<div id="cek_telp"></div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Telepon / WA</label>
				<div class="col-lg-4">
					<input type="tel" name="telp_pedagang" id="telp_pedagang" value="<?= $row->telp_pedagang;?>" class="form-control" placeholder="Nomor telepon / whatsapp" required>
					<div class="form-text text-muted">Kosongkan jika tidak ada</div>
					<input type="hidden" id="telp_cek" name="telp_cek" value="<?= $row->telp_cek;?>">
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Tarif Retribusi</label>
				<div class="col-lg-4">
					<input type="tel" name="tarif" id="tarif" value="<?= $row->tarif;?>" class="form-control" placeholder="Tarif retribusi" required>
				</div>
			</div>

			<div class="text-end">
				<button type="submit" id="simpan" class="btn btn-primary" onclick="return confirm('Anda yakin data sudah benar?')">Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
			</div>
		</form>
	</div>
</div>

<?php }} else { ?>
<div class="alert alert-danger alert-icon-start alert-dismissible fade show">
	<span class="alert-icon bg-danger text-white">
		<i class="ph-x-circle"></i>
	</span>
	<span class="fw-semibold">Maaf!</span> Data Tidak Ditemukan.
	<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>

<script type="text/javascript">
	$(document).ready(function() {
		var telp = $("#telp_pedagang").val();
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
					//$("#simpan").prop('disabled', false);
				} else if (json.data[0].status == "offline") {
					$("#cek_telp").html("<div class='alert alert-danger border-0 alert-dismissible fade show'>Nomor Whatsapp TIDAK AKTIF, harap gunakan nomor yang AKTIF.</div>");
					$("#telp_cek").val("0");
					//$("#simpan").prop('disabled', true);
				} else {
					$("#cek_telp").html("");
					//$("#simpan").prop('disabled', false);
				}
			}
		});
	});
	
	jQuery(function($) {
		$("#telp_pedagang").keyup(function() {
			if ($("#telp_pedagang").val().length > 9) {
				var telp = $("#telp_pedagang").val();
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
							//$("#simpan").prop('disabled', false);
						} else if (json.data[0].status == "offline") {
							$("#cek_telp").html("<div class='alert alert-danger border-0 alert-dismissible fade show'>Nomor Whatsapp TIDAK AKTIF, harap gunakan nomor yang AKTIF.</div>");
							$("#telp_cek").val("0");
							//$("#simpan").prop('disabled', true);
						} else {
							$("#cek_telp").html("");
							//$("#simpan").prop('disabled', false);
						}
					}
				});
			};
		});
	});
</script>