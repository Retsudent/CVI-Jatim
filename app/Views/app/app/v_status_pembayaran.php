<?php foreach($dt_cetak as $row){ ?>
<div class="appHeader">
	<div class="pageTitle">
		<img src="<?php echo base_url('assets/app/img/logo.png');?>" alt="logo" class="logo">
	</div>
</div>

<div id="appCapsule">
	<div class="section wallet-card-section pt-2">
		<div class="wallet-card">
			
			<div class="text-center">
				<img src="<?php echo base_url('assets/app/img/sample/photo/sukses.png');?>" alt="img" class="imaged w-50">
			</div>
			
			<div class="transactions mt-2">
				<div class="item" style="background: #FBF6FE;">
					<div class="detail" >
						<img style="margin-left: -15px;" src="<?php echo base_url('assets/app/img/svg/money-tick.svg');?>" alt="img" class="image-block imaged w48">
						<div>
							<strong>Pembayaran Berhasil</strong>
							<p><?= date('d F Y',strtotime($row->tgl_bayar));?></p>
						</div>
					</div>
				</div>
			</div>
			
			<div class="row mt-3 mb-1">
				<div class="col-12">
					<div class="stat-box" style="border: 2px solid #7B2CBF;">
						<div class="row text-center">
							<div class="col">
								<ul class="list-unstyled">
									<li><h3>&nbsp; Bukti Pembayaran</h3></li>
									<li><h4>&nbsp; <?= $row->no_kwitansi;?></h4></li>
								</ul>
							</div>
						</div>
						<div class="row mt-2">
							<div class="col">
								<ul class="list-unstyled">
									<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; JAYA ABADI</h4></li>
									<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/location-mobile1.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; Pasar Besar L3/B-1</h4></li>
									<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/card.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; 281223111001</h4></li>
									<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/transaction-minus.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; Maret 2024</h4></li>
									<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/barcode.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; X2GR18RZ</h4></li>
								</ul>
							</div>
						</div>
						<div class="row mt-2">
							
							<div class="col-3">
								<ul class="list-unstyled text-center">
									<li><img  src="<?php echo base_url('assets/app/img/sample/photo/qrcode.png');?>" alt="img" class="image-block imaged w64"></li>
									<li><small>X25V15</small></li>
								</ul>
							</div>
							<div class="col-8 mt-1">
								<ul class="list-unstyled">
									<li><strong>Pembayaran Berhasil</strong></li>
									<li><small>Sabtu, 7 Mei 2024</small></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
			<a href="<?php echo site_url('homeapp');?>" class="btn mt-2 mb-1 btn-primary btn-block">Unduh Bukti Pembayaran</a>
		</div>
	</div>
</div>
<?php } ?>
