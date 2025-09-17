<div class="card">
	<div class="card-header">
		<h5 class="mb-0">Formulir <?= $headertitle; ?></h5>
	</div>

	<div class="card-body border-top">
		<form action="<?= site_url('retribusi/prosestambahtagihan'); ?>" method="post">
			<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Pasar</label>
				<div class="col-lg-10">
					<select name="pasar" id="pasar" class="form-control form-control-select2" data-placeholder="Pilih pasar..." required>
						<option></option>
						<?php foreach($dt_pasar as $row){ ?>
						<option value="<?= $row->id_pasar;?>"><?= $row->nama_pasar;?></option>
						<?php } ?>
					</select>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Pedagang</label>
				<div class="col-lg-10">
					<select name="pedagang" id="pedagang" class="form-control form-control-select2" data-placeholder="Pilih pedagang..." required>
						<option></option>
					</select>
				</div>
			</div>
			
			<input type="hidden" id="id_pedagang" class="form-control" readonly>
			<input type="hidden" id="tarif" class="form-control" readonly>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Nama Pedagang</label>
				<div class="col-lg-4">
					<input type="text" id="nama_pedagang" class="form-control" readonly>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Nama Lapak</label>
				<div class="col-lg-4">
					<input type="text" id="nama_lapak" class="form-control" readonly>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Sisa Tagihan</label>
				<div class="col-lg-4">
					<input type="text" id="tagihan_sisa" class="form-control" readonly>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Kode Billing</label>
				<div class="col-lg-4">
					<input type="text" id="kode_billing" class="form-control" readonly>
				</div>
			</div>

			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Tanggal Tagihan</label>
				<div class="col-lg-4">
					<input type="text" name="tgl_tagihan" id="tgl_tagihan" class="form-control daterange-single" class="form-control" required>
				</div>
				
				<label class="col-lg-2 col-form-label text-lg-end">Jumlah Tagihan</label>
				<div class="col-lg-4">
					<input type="text" name="jml_tagihan" id="jml_tagihan" class="form-control" placeholder="Jumlah tagihan yang akan dibayar" required>
				</div>
			</div>
			
			<div class="row mb-3">
				<label class="col-lg-2 col-form-label text-lg-end">Total Tagihan</label>
				<div class="col-lg-4">
					<input type="text" name="tagihan_total" id="tagihan_total" class="form-control" placeholder="Jumlah nominal yang akan dibayar">
				</div>
			</div>

			<div class="text-end">
				<button type="submit" class="btn btn-primary" onclick="return confirm('Anda yakin data sudah benar?')">Kirim Formulir <i class="ph-paper-plane-tilt ms-2"></i></button>
			</div>
		</form>
	</div>
</div>


<script type="text/javascript">
	jQuery(function($) {
		$("#pasar").on("select2:select", function(e) {
			var psr = $("#pasar").val();
			$.ajax({
				url: "<?= base_url('master/get_pedagang'); ?>",
				type: 'GET',
				data: {
					'id': psr,
				},
				success: function(data) {
					console.log(data);
					$("#pedagang").html("");
					$("#pedagang").append(
						"<option></option>"
					);
					$.each(JSON.parse(data), function(key, i) {
						console.log(this.id);
						$("#pedagang").append(
							"<option value=" + this.id_pedagang + ">" + this.nama_pedagang + " - " + this.nama_lapak + "</option>"
						);
					});
				},
				failed: function(data) {
					alert('Gagal mendapatkan pedagang!');
				}
			});
		});
		
		$("#pedagang").on("select2:select", function(e) {
			var pdg = $("#pedagang").val();
			$.ajax({
				url: "<?php echo base_url('master/get_datapedagang'); ?>",
				type: 'GET',
				data: {
					'id': pdg,
				},
				success: function(data) {
					var obj = JSON.parse(data);
					if (obj == "") {

					} else {
						$("#nama_pedagang").val(obj[0].nama_pedagang);
						$("#nama_lapak").val(obj[0].nama_lapak);
						$("#kode_billing").val(obj[0].kode_billing);
						$("#tarif").val(obj[0].tarif);
					}
				}
			});
			
			$.ajax({
				url: "<?php echo base_url('master/get_sisatagihanpedagang'); ?>",
				type: 'GET',
				data: {
					'id': pdg,
				},
				success: function(data) {
					var obj = JSON.parse(data);
					//alert(obj[0].tagihan);
					if (obj[0].tagihan == null) {
						$("#tagihan_sisa").val(0);
					} else {
						$("#tagihan_sisa").val(obj[0].tagihan);
					}
				}
			});
		});
		
		$("#jml_tagihan").keyup(function(){
			var jmltrf;
			var tagtotal;
			var jml = parseFloat($('#jml_tagihan').val());
			var trf = parseFloat($('#tarif').val());
			var sisa = parseFloat($('#tagihan_sisa').val());
			
			jmltrf = jml*trf;
			tagtotal = jmltrf+sisa;
			
			$('#tagihan_total').val(tagtotal);
		});
	});
</script>