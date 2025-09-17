<?php if(!empty($dt_pedagang)){ foreach($dt_pedagang as $row){ ?>
<div class="row mt-2">
	<div class="col-12">
		<div class="stat-box" style="border: 2px solid #7B2CBF;">
			<div class="row">
				<div class="col-8">
					<ul class="list-unstyled">
						<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->nama_lapak;?></h4></li>
						<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/location-mobile1.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; L3/B-1</h4></li>
						<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/card.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->kode_billing;?></h4></li>
						<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/user-square.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->nama_pedagang;?></h4></li>
						<li><img style="float: left;" src="<?php echo base_url('assets/app/img/svg/barcode.svg');?>" alt="img" class="image-block imaged w16"><h4>&nbsp; <?= $row->jualan;?></h4></li>
					</ul>
				</div>
				<div class="col-4 text-center">
					<a href="<?php echo site_url('appadmin/lihatpedagang/'.$row->id_pedagang);?>">
						<ul class="list-unstyled text-center">
							<li>
								<img style="float: center;" src="<?php echo base_url('assets/app/img/svg/shop.svg');?>" alt="img" class="image-block mt-2 imaged w48">
							</li>
							<button class="btn btn-primary btn-block mt-2 btn-sm">Detail</button>
						</ul>
					</a>
				</div>
			</div>
		</div>
	</div>
</div>
<?php }} else { ?>
<div class="row mt-2">
	<div class="col-12">
		<div class="alert alert-danger">Data Tidak Ditemukan</div>
	</div>
</div>
<?php } ?>