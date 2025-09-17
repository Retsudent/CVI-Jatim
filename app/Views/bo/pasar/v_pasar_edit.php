<?php if(!empty($dt_pasar)){
foreach ($dt_pasar as $row){ ?>
		
<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?= $headertitle; ?></h5>
	</div>

	<div class="card-body border-top">
		<form action="<?= site_url('pasar/prosesedit/'.$row->id_pasar); ?>" method="post">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			<input type="hidden" name="idx" value="<?= $row->id_pasar;?>">
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Nama Pasar</label>
				<div class="col-lg-4">
					<input type="text" name="nama_pasar" id="nama_pasar" value="<?= $row->nama_pasar;?>" class="form-control" placeholder="Nama Pasar" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Kode Pasar</label>
				<div class="col-lg-4">
					<input type="text" name="kode_pasar" id="kode_pasar" value="<?= $row->kode_pasar;?>" class="form-control" placeholder="Kode Pasar" required>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Kecamatan</label>
				<div class="col-lg-4">
					<select name="kecamatan" id="kecamatan" class="form-control form-control-select2" data-placeholder="Pilih kecamatan..." required>
						<option></option>
						<?php foreach ($dt_kecamatan as $kec) {
							if ($row->id_kecamatan == $kec->id_kecamatan) { ?>
							<option value="<?= $row->id_kecamatan; ?>" selected><?= $kec->nama_kecamatan; ?></option>
							<?php } else { ?>
							<option value="<?= $kec->id_kecamatan; ?>"><?= $kec->nama_kecamatan; ?></option>
						<?php }} ?>
					</select>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Kelurahan</label>
				<div class="col-lg-4">
					<select name="desa" id="desa" class="form-control form-control-select2" data-placeholder="Pilih desa..." required>
						<option></option>
						<?php foreach ($dt_desa as $des) {
							if ($row->id_desa == $des->id_desa) { ?>
							<option value="<?= $row->id_desa; ?>" selected><?= $des->nama_desa; ?></option>
							<?php } else { ?>
							<option value="<?= $des->id_desa; ?>"><?= $des->nama_desa; ?></option>
						<?php }} ?>
					</select>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Alamat</label>
				<div class="col-lg-10">
					<textarea rows="3" cols="3" name="alamat_pasar" id="alamat_pasar" class="form-control" placeholder="Alamat Pasar"><?= $row->alamat_pasar;?></textarea>
				</div>
			</div>

			<div class="text-end">
				<button type="submit" class="btn btn-primary" onclick="return confirm('Anda yakin data sudah benar?')">Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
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
	jQuery(function($) {
		$("#kecamatan").on("select2:select", function(e) {
			var kec = $("#kecamatan").val();
			$.ajax({
				url: "<?= base_url('master/get_desa'); ?>",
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