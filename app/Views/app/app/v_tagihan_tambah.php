
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

<div id="appCapsule">
	<div class="section mt-1 mb-2">
		<div class="section-title">Formulir Tambah Tagihan Retribusi</div>
		<div class="card">
			<div class="card-body">
				<form action="<?= site_url('appadmin/prosestambahtagihan');?>" method="post">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="pasar">Pasar</label>
							<select class="form-control custom-select" name="pasar" id="pasar">
								<option selected disabled>Pilih Pasar</option>
								<?php foreach($dt_pasar as $row){ ?>
								<option value="<?= $row->id_pasar;?>"><?= $row->nama_pasar;?></option>
								<?php } ?>
							</select>
						</div>
					</div>
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="pedagang">Pedagang</label>
							<select class="form-control custom-select" name="pedagang" id="pedagang">
								<option selected disabled>Pilih Pedagang</option>
							</select>
						</div>
					</div>
					<input type="hidden" id="id_pedagang" class="form-control" readonly>
					<input type="hidden" id="tarif" class="form-control" readonly>
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="nama_pedagang">Nama Pedagang</label>
							<input type="text" class="form-control" id="nama_pedagang" readonly>
							<i class="clear-input">
								<ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
							</i>
						</div>
					</div>
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="nama_lapak">Nama Lapak</label>
							<input type="text" class="form-control" id="nama_lapak" readonly>
							<i class="clear-input">
								<ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
							</i>
						</div>
					</div>
					 <div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="sisa_tagihan">Sisa Tagihan</label>
							<input type="number" class="form-control" id="tagihan_sisa" readonly>
							<i class="clear-input">
								<ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
							</i>
						</div>
					</div>
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="kode_billing">Kode Billing</label>
							<input type="text" class="form-control" id="kode_billing" readonly>
							<i class="clear-input">
								<ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
							</i>
						</div>
					</div>
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="tanggal_tagihan">Tanggal Tagihan</label>
							<input type="date" class="form-control" name="tgl_tagihan" id="tgl_tagihan" placeholder="Pilih tanggal tagihan" required>
						</div>
					</div>
					 <div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="jumlah_tagihan">Jumlah Tagihan</label>
							<input type="number" class="form-control" name="jml_tagihan" id="jml_tagihan" required>
							<i class="clear-input">
								<ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
							</i>
						</div>
					</div>
					 <div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="total_tagihan">Total Tagihan</label>
							<input type="number" class="form-control" name="tagihan_total" id="tagihan_total">
							<i class="clear-input">
								<ion-icon name="close-circle" role="img" class="md hydrated" aria-label="close circle"></ion-icon>
							</i>
						</div>
					</div>
					<button type="submit" class="btn btn-primary btn-block mt-2">Kirim Formulir</button>
				</form>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	jQuery(function($) {
		$("#pasar").change(function(e){
			var psr = $("#pasar").val();
			$.ajax({
				url: "<?= base_url('appadmin/get_pedagang'); ?>",
				type: 'GET',
				data: {
					'id': psr,
				},
				success: function(data) {
					console.log(data);
					$("#pedagang").html("");
					$("#pedagang").append(
						"<option selected disabled>Pilih Pedagang</option>"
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
		
		$("#pedagang").change(function(e){
			var pdg = $("#pedagang").val();
			$.ajax({
				url: "<?php echo base_url('appadmin/get_datapedagang'); ?>",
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
				url: "<?php echo base_url('appadmin/get_sisatagihanpedagang'); ?>",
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