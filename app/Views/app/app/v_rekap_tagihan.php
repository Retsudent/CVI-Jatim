
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

<div id="appCapsule">
	<div class="section mt-2 mb-2">
		<?php foreach($dt_pedagang as $row){ ?>
		<div class="section-title text-center">Rekap Tagihan Pedagang <?= $row->nama_pedagang;?></div>
		<div class="row mt-1">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="row">
						<div class="col-12">
							<ul class="list-unstyled">
								<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->nama_lapak;?></h4></li>
								<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/location-mobile1.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; Pasar Besar L3/B-1</h4></li>
								<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/card.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->kode_billing;?></h4></li>
								<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/call.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->telp_pedagang;?></h4></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		
		<div class="card">
			<div class="card-body">
				<form action="<?php echo site_url('appadmin/prosesrekaptagihan'); ?>" method="post" id="search-form">
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
					<input type="hidden" name="idx" value="<?= $row->id_pedagang; ?>">
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label" for="opsi">Pilih status tagihan</label>
							<select class="form-control custom-select" name="status" id="status" required>
								<option selected disabled>Pilih Opsi</option>
								<option value="%%">Semua</option>
								<option value="1">Lunas</option>
								<option value="0">Belum Lunas</option>
								<option value="3">Tunai</option>
								<option value="2">Pending</option>
							</select>
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label">Tanggal Mulai</label>
							<input type="date" class="form-control" id="tglawal" name="tglawal">
						</div>
					</div>
					
					<div class="form-group boxed">
						<div class="input-wrapper">
							<label class="label">Tanggal Selesai</label>
							<input type="date" class="form-control" id="tglakhir" name="tglakhir">
						</div>
					</div>
					<button  type="submit" class="btn btn-primary btn-block mt-2">Cari Data</button>
				</form>
			</div>
		</div>
		<?php } ?>
	</div>
	
	<div class="section mt-2">
		<div id="formcari"></div>
	</div>
</div>

<script type="text/javascript">
	$('#search-form').submit(function(e) {
		e.preventDefault();
		$.ajax({
			type: $(this).attr('method'),
			url: $(this).attr('action'),
			data: $(this).serialize(),
			beforeSend: function(s){
				$('#formcari').html('<div class="row mt-2"><div class="col-12"><div class="alert alert-warning">Please wait...</div></div></div>');
			},
			success: function(data){
				$('#formcari').html(data);
			},
			failed: function(data){
				$('#formcari').html('<div class="row mt-2"><div class="col-12"><div class="alert alert-danger">Gagal mendapatkan data</div></div></div>');
			}
		});
	});
</script>
