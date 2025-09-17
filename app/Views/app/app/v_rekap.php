
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>
<!-- * App Header -->
<!-- App Capsule -->

<!-- * App Capsule -->
<script src="<?php echo base_url('assets/app/js/plugins/apexcharts/apexcharts.min.js'); ?>"></script>



<div id="appCapsule">
	<!-- Cek Data -->
	<div class="section ">
	<div class="section-title">Cari Data Pedagang</div>
		<input type="hidden" name="#" value="#">	
		<form action="#" method="post" id="search-form">
			<div class="form-group searchbox">
				<input style="border: 1px solid #09186C; border-top-left-radius: 15px; border-top-right-radius: 15px; border-bottom-right-radius: 15px; border-bottom-left-radius: 15px;" 
					type="text" name="no_uji" class="form-control" id="no_uji" placeholder="Masukkan Kode Toko/Kios" type="submit" oninvalid="this.setCustomValidity('Data tidak boleh kosong')" oninput="setCustomValidity('')" required>
				<i class="input-icon">
					<ion-icon name="search-outline" role="img" class="md hydrated" aria-label="search outline"></ion-icon>
				</i>
			</div>
		</form>
    </div>
	<!-- * Cek Data -->
	
	<!-- Menu -->
	<div class="section wallet-card-bg mt-3" style="box-shadow: 0 0px 0px 0 rgba(0, 0, 0, 0.09);">
		<div class="wallet-card" style="border: 2px solid #7B2CBF; padding: 20px 4px;">
			<div class="wallet-footer">
				<div class="item">
					<a href="<?php echo site_url('peta');?>">
						<div class="icon-wrapper shadow">
							<img src="<?php echo base_url('assets/app/img/svg/status-up.svg');?>" class="imaged w48"/>
						</div>
						<h4 class="strong" style="color: #10002B;">Rekap</h4>
					</a>
				</div>
				
				<div class="item">
					<a href="<?php echo site_url('webapp');?>">
						<div class="icon-wrapper shadow">
							<img src="<?php echo base_url('assets/app/img/svg/wallet-add-1.svg');?>" class="imaged w48"/>
						</div>
						<h4 class="strong" style="color: #10002B;">Tagihan</h4>
					</a>
				</div>
				
				<div class="item">
					<a href="<?php echo site_url('webapp');?>">
						<div class="icon-wrapper shadow">
							<img src="<?php echo base_url('assets/app/img/svg/scan-barcode.svg');?>" class="imaged w48"/>
						</div>
						<h4 class="strong" style="color: #10002B;">Barcode</h4>
					</a>
				</div>
				
			</div>
		</div>
	
		<!-- * Menu -->
		
		
		<!-- Stats -->
		<div class="row mt-2">
			<div class="col-6">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="title" style="color: #10002B;">Toko/Kios Aktif</div>
						<div class="row">
							<div class="col">
								<div class="value" style="color: #3C096C; font-size: 37px;">5758</div>
							</div>
							<div class="col">
								<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block imaged w36">
							</div>
						</div>
				</div>
			</div>
			<div class="col-6">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="title" style="color: #10002B;">Toko/Kios Tidak Aktif</div>
						<div class="row">
							<div class="col">
								<div class="value" style="color: #3C096C; font-size: 37px;">852</div>
							</div>
							<div class="col">
								<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block imaged w36">
							</div>
						</div>
				</div>
			</div>
		</div>
        <!-- * Stats -->
		<!-- Stats -->
		<div class="row mt-2">
			<div class="col-6">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="title" style="color: #10002B;">Toko/Kios Buka</div>
						<div class="row">
							<div class="col">
								<div class="value" style="color: #3C096C; font-size: 37px;">2785</div>
							</div>
							<div class="col">
								<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/tick-square.svg');?>" alt="img" class="image-block imaged w36">
							</div>
						</div>
				</div>
			</div>
			<div class="col-6">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="title" style="color: #10002B;">Toko/Kios Tutup</div>
						<div class="row">
							<div class="col">
								<div class="value" style="color: #3C096C; font-size: 37px;">85</div>
							</div>
							<div class="col">
								<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/close-square.svg');?>" alt="img" class="image-block imaged w36">
							</div>
						</div>
				</div>
			</div>
		</div>
		
		<div class="row mt-2 mb-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="title" style="color: #10002B;">Total Retribusi Terbayar Tahun Ini</div>
						<div class="row">
							<div class="col">
								<div class="value" style="color: #3C096C; font-size: 37px;">86.000.000</div>
							</div>
							<div class="col">
								<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/moneys.svg');?>" alt="img" class="image-block imaged w36">
							</div>
						</div>
				</div>
			</div>
		</div>
		
		<div class="row mt-2 mb-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="title" style="color: #10002B;">Retribusi Hari Ini</div>
						<div class="row">
							<div class="col">
								<div class="value" style="color: #3C096C; font-size: 37px;">16.000.000</div>
							</div>
							<div class="col">
								<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/money-2-cash.svg');?>" alt="img" class="image-block imaged w36">
							</div>
						</div>
				</div>
			</div>
		</div>
		
		<div class="row mt-2 mb-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="title" style="color: #10002B;">Tagihan Retribusi Hari Ini</div>
						<div class="row">
							<div class="col">
								<div class="value" style="color: #3C096C; font-size: 37px;">2785</div>
							</div>
							<div class="col">
								<img style="float: right;" src="<?php echo base_url('assets/app/img/svg/transaction-minus.svg');?>" alt="img" class="image-block imaged w36">
							</div>
						</div>
				</div>
			</div>
		</div>
        <!-- * Stats -->
		
	</div>
	</div>
</div>
