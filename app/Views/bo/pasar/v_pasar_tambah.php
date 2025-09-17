<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?php echo $headertitle; ?></h5>
	</div>

	<div class="card-body border-top">
		<form action="<?php echo site_url('pasar/prosestambah'); ?>" method="post">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Nama Pasar</label>
				<div class="col-lg-4">
					<input type="text" name="nama_pasar" id="nama_pasar" class="form-control" placeholder="Nama Pasar" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Kode Pasar</label>
				<div class="col-lg-4">
					<input type="text" name="kode_pasar" id="kode_pasar" class="form-control" placeholder="Kode Pasar" required>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Kecamatan</label>
				<div class="col-lg-4">
					<select name="kecamatan" id="kecamatan" class="form-control form-control-select2" data-placeholder="Pilih kecamatan..." required>
						<option></option>
						<?php foreach($dt_kecamatan as $row){ ?>
						<option value="<?= $row->id_kecamatan;?>"><?= $row->nama_kecamatan;?></option>
						<?php } ?>
					</select>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Kelurahan</label>
				<div class="col-lg-4">
					<select name="desa" id="desa" class="form-control form-control-select2" data-placeholder="Pilih desa..." required>
						<option></option>
					</select>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Alamat</label>
				<div class="col-lg-10">
					<textarea rows="3" cols="3" name="alamat_pasar" id="alamat_pasar" class="form-control" placeholder="Alamat Pasar"></textarea>
				</div>
			</div>
			
			<!--
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Foto Pasar </label>
				<div class="col-lg-10">
					<input type="file" name="foto_pasar" id="foto_pasar" class="form-control">
					<div class="form-text text-muted">Accepted formats: gif, png, jpg. Max file size 2Mb</div>
				</div>
			</div>
			-->

			<div class="text-end">
				<button type="submit" class="btn btn-primary" onclick="return confirm('Anda yakin data sudah benar?')">Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
			</div>
		</form>
	</div>
</div>

<script type="text/javascript">
	jQuery(function($) {
		$("#kecamatan").on("select2:select", function(e) {
			var kec = $("#kecamatan").val();
			$.ajax({
				url: "<?php echo base_url('master/get_desa'); ?>",
				type: 'GET',
				data: {
					'id': kec,
				},
				success: function(data) {
					// alert();
					console.log(data);
					// $('#makul_id').html(data);
					$("#desa").html("");
					$("#desa").append(
						"<option></option>"
					);
					$.each(JSON.parse(data), function(key, i) {
						console.log(this.id);
						$("#desa").append(
							"<option value=" + this.id_desa + ">" + this.nama_desa + "</option>"
						);
					});
				},
				failed: function(data) {
					alert('Gagal mendapatkan desa!');
				}
			});
		});
	});
</script>