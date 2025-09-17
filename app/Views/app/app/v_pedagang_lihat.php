<div class="appHeader">
	<div class="pageTitle">
		
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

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
							
							<a href="<?php echo site_url('appadmin/rekaptagihan/'.$row->id_pedagang);?>">
								<button type="button" class="btn btn-primary btn-block">
									<ion-icon name="document-outline" role="img" class="md hydrated" aria-label="add outline"></ion-icon>
									Rekap Tagihan
								</button>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<?php if(isset($dt_tagihan)){ foreach($dt_tagihan as $row){ ?>
		<div class="row mt-2">
			<div class="col-12">
				<div class="stat-box" style="border: 2px solid #7B2CBF;">
					<div class="row">
						<div class="col-8">
							<ul class="list-unstyled">
								<li><strong>Tagihan Belum Bayar</strong></li>
								<li><small>Segera lakukan pembayaran</small></li>
							</ul>
						</div>
						<div class="col text-center">
							<ul class="list-unstyled text-center">
								<span class="badge badge-danger">Belum</span>
								<li><div class="value text-center mt-1" style="color: #3C096C; font-size: 25px;"><?= number_to_currency($row->tagihan, 'IDR', 'id_ID', 0);?></div></li>
								<a href="<?php echo site_url('appadmin/metodepembayaran/'.$row->id_pedagang);?>" class="btn btn-primary btn-block mt-1 btn-sm">Bayar</a>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php }} ?>
	</div>
</div>
<?php } ?>
