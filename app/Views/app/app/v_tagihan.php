
<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

<div id="appCapsule">
	<div class="section mt-3 mb-3">
		<div class="card">
			<a href="<?php echo site_url('appadmin/tagihanpedagang');?>">
			<button type="button" class="btn btn-primary btn-lg btn-block">
				<ion-icon name="storefront-outline" role="img" class="md hydrated" aria-label="Tagihan Pedagang"></ion-icon>
				TAGIHAN PEDAGANG
			</button>
			</a>
		</div>
	</div>
	
	<div class="section mt-3 mb-3">
		<div class="card">
			<a href="<?php echo site_url('appadmin/tagihanpending');?>">
			<button type="button" class="btn btn-primary btn-lg btn-block">
				<ion-icon name="reader-outline" role="img" class="md hydrated" aria-label="Tagihan Tanggal"></ion-icon>
				TAGIHAN PENDING
			</button>
			</a>
		</div>
	</div>
	
	<div class="section mt-3 mb-3">
		<div class="card">
			<a href="<?php echo site_url('appadmin/tambahtagihan');?>">
			<button type="button" class="btn btn-primary btn-lg btn-block">
				<ion-icon name="add-outline" role="img" class="md hydrated" aria-label="Tambah Tagihan"></ion-icon>
				TAMBAH TAGIHAN
			</button>
			</a>
		</div>
	</div>
	
	<div class="section mt-3 mb-3">
		<div class="card">
			<a href="<?php echo site_url('appadmin/pembayaran');?>">
			<button type="button" class="btn btn-primary btn-lg btn-block">
				<ion-icon name="receipt-outline" role="img" class="md hydrated" aria-label="Pembayaran Pedagang"></ion-icon>
				REKAP PEMBAYARAN
			</button>
			</a>
		</div>
	</div>
</div>
