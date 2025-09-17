<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>
<!-- * App Header -->
<!-- App Capsule -->

<!-- * App Capsule -->
<script src="<?php echo base_url('assets/app/js/plugins/apexcharts/apexcharts.min.js'); ?>"></script>

<?php foreach($dt_pedagang as $row){ ?>
<div id="appCapsule">
	<div class="section mt-3 text-center">
		<div class="avatar-section">
			<a href="#">
				<img src="<?php echo base_url('assets/app/img/svg/shop.svg');?>" alt="avatar" class="imaged w100 rounded">
				<span class="button">
					<ion-icon name="camera-outline" role="img" class="md hydrated" aria-label="camera outline"></ion-icon>
				</span>
			</a>
		</div>
	</div>
	
	<div class="section mb-3">
		<div class="row mt-3">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="row">
						<div class="col-12">
							<ul class="list-unstyled">
								<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->nama_lapak;?></h4></li>
								<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/location-mobile1.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; Pasar Besar L3/B-1</h4></li>
								<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/card.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->kode_billing;?></h4></li>
								<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/user-square.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->nama_pedagang;?></h4></li>
								<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/call.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->telp_pedagang;?></h4></li>
								<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/barcode.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->jualan;?></h4></li>
								<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/lamp-on.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; Aktif</h4></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="row mt-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="row">
						<div class="col-8">
							<ul class="list-unstyled">
								<li><strong>Tagihan Bulan Mei 2024</strong></li>
								<li><small>Belum Bayar, Jatuh Tempo pada 20 Mei 2024</small></li>
							</ul>
						</div>
						<div class="col text-center">
							<ul class="list-unstyled text-center">
								<span class="badge badge-danger">Belum</span>
								<li><div class="value text-center mt-1" style="color: #3C096C; font-size: 25px;">16.000</div></li>
								<a href="<?php echo base_url('homeapp/metodepembayaran');?>" class="btn btn-primary btn-block mt-1 btn-sm">Bayar</a>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="row mt-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="row">
						<div class="col-8">
							<ul class="list-unstyled">
								<li><strong>Tagihan Bulan April 2024</strong></li>
								<li><small>Belum Bayar, Jatuh Tempo pada 20 April 2024</small></li>
							</ul>
						</div>
						<div class="col text-center">
							<ul class="list-unstyled text-center">
								<span class="badge badge-success">Terbayar</span>
								<li><div class="value text-center mt-1" style="color: #3C096C; font-size: 25px;">16.000</div></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="row mt-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="row">
						<div class="col-8">
							<ul class="list-unstyled">
								<li><strong>Tagihan Bulan Maret 2024</strong></li>
								<li><small>Belum Bayar, Jatuh Tempo pada 20 Maret 2024</small></li>
							</ul>
						</div>
						<div class="col text-center">
							<ul class="list-unstyled text-center">
								<span class="badge badge-secondary">Pending</span>
								<li><div class="value text-center mt-1" style="color: #3C096C; font-size: 25px;">16.000</div></li>
								<a href="<?php echo base_url('homeapp/metodepembayaran');?>" class="btn btn-primary btn-block mt-1 btn-sm">Bayar</a>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="row mt-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="row">
						<div class="col-8">
							<ul class="list-unstyled">
								<li><strong>Tagihan Bulan Februari 2024</strong></li>
								<li><small>Belum Bayar, Jatuh Tempo pada 20 Februari 2024</small></li>
							</ul>
						</div>
						<div class="col text-center">
							<ul class="list-unstyled text-center">
								<span class="badge badge-warning">L. Petugas</span>
								<li><div class="value text-center mt-1" style="color: #3C096C; font-size: 25px;">16.000</div></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php } ?>
